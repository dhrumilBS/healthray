<?php
/**
 * Class WPCF7R_Html_Context file.
 *
 * @package Redirection_For_Contact_Form_7
 */

defined( 'ABSPATH' ) || exit;

/**
 * Read HTML the way the browser's tokenizer does, to tell where inserted text stays text.
 *
 * Markup this reader does not follow exactly like the browser makes it give up: nothing after it counts as text.
 */
class WPCF7R_Html_Context {

	/**
	 * Attributes whose quoted value is shown or stored as text, never parsed as a URL, script, style or markup.
	 *
	 * @var string
	 */
	private const TEXT_ATTRIBUTES = '/^(?:title|alt|placeholder|value|label|class|id|name|lang|dir|content|aria-[a-z-]+|data-[a-z0-9_.-]+)$/';

	/**
	 * Elements whose content is raw text or escapable raw text, read until their end tag.
	 *
	 * @var list<string>
	 */
	private const RAW_TEXT_ELEMENTS = array( 'script', 'style', 'xmp', 'iframe', 'noembed', 'noframes', 'plaintext', 'textarea', 'title' );

	/**
	 * Elements whose content the browser parses by rules this reader does not follow: select content, noscript
	 * (markup or raw text depending on scripting), and MathML.
	 *
	 * @var list<string>
	 */
	private const UNMODELED_ELEMENTS = array( 'select', 'noscript', 'math' );

	/**
	 * SVG elements whose content is parsed like ordinary markup; any other element inside svg is not followed.
	 *
	 * @var list<string>
	 */
	private const SVG_ELEMENTS = array( 'svg', 'g', 'path', 'circle', 'rect', 'line', 'polyline', 'polygon', 'ellipse', 'defs', 'use', 'symbol', 'lineargradient', 'radialgradient', 'stop', 'clippath', 'mask', 'pattern', 'text', 'tspan' );

	/**
	 * Characters the HTML tokenizer reads as white space.
	 *
	 * @var string
	 */
	private const WHITESPACE = " \t\n\f\r";

	/**
	 * Raw text elements whose content is escapable: character references are decoded, so it is shown as text.
	 *
	 * @var list<string>
	 */
	private const ESCAPABLE_RAW_TEXT_ELEMENTS = array( 'textarea', 'title' );

	/**
	 * Tokenizer state at the character being read.
	 *
	 * @var string
	 */
	private $state = 'data';

	/**
	 * Lower case name of the tag being read.
	 *
	 * @var string
	 */
	private $tag = '';

	/**
	 * Whether the tag being read is an end tag.
	 *
	 * @var bool
	 */
	private $closing = false;

	/**
	 * Lower case name of the attribute being read.
	 *
	 * @var string
	 */
	private $attribute = '';

	/**
	 * Raw text element whose content is being read.
	 *
	 * @var string
	 */
	private $raw_element = '';

	/**
	 * Names of the open svg elements, innermost last.
	 *
	 * @var list<string>
	 */
	private $foreign = array();

	/**
	 * Whether the tag being read ends with "/>".
	 *
	 * @var bool
	 */
	private $self_closing = false;

	/**
	 * Whether markup this reader does not follow has been read.
	 *
	 * @var bool
	 */
	private $lost = false;

	/**
	 * Expand self-closing tags of elements that are not void, as jQuery before 3.5 does before it parses HTML.
	 *
	 * WordPress before 5.6 bundles such a jQuery, and it turns "<textarea/>" into "<textarea></textarea>", which
	 * newer versions parse as an open textarea. Expanding until nothing changes gives HTML every version parses alike.
	 *
	 * @param string $html HTML to expand.
	 * @return string
	 */
	public static function expand_self_closing_tags( string $html ): string {
		do {
			$previous = $html;
			$html     = (string) preg_replace( '/<(?!area|br|col|embed|hr|img|input|link|meta|param)(([\w:-]+)[^>]*)\/>/i', '<$1></$2>', $html );
		} while ( $html !== $previous );

		return $html;
	}

	/**
	 * Read HTML from its start and list the inserted values it does not read as text from their first to last character.
	 *
	 * @param string                            $html  HTML with the values inserted.
	 * @param array<int, array{0: int, 1: int}> $spans Offset and length of each inserted value, by key.
	 * @return list<int> Keys of the values that are read in another state, or as part of a longer token.
	 */
	public static function values_outside_text( string $html, array $spans ): array {
		$owners = array();

		foreach ( $spans as $key => $span ) {
			for ( $offset = $span[0]; $offset < $span[0] + $span[1]; $offset++ ) {
				$owners[ $offset ] = $key;
			}
		}

		$context = new self();
		$outside = array();
		$length  = strlen( $html );

		for ( $i = 0; $i < $length; $i++ ) {
			$keeps = $context->keeps_text();
			$read  = $context->read( $html, $i );

			for ( $offset = $i; $offset <= $i + $read; $offset++ ) {
				if ( isset( $owners[ $offset ] ) && ( ! $keeps || $offset > $i ) ) {
					$outside[ $owners[ $offset ] ] = $owners[ $offset ];
				}
			}

			$i += $read;
		}

		return array_values( $outside );
	}

	/**
	 * Read HTML from its start and list where its attribute values are.
	 *
	 * @param string $html HTML to read.
	 * @return list<array{attribute: string, start: int, length: int, quoted: bool}> Each attribute value, by offset
	 *         and length without quotes; a value the HTML ends inside of is left out.
	 */
	public static function attribute_values( string $html ): array {
		$context = new self();
		$values  = array();
		$open    = null;
		$length  = strlen( $html );

		for ( $i = 0; $i < $length && ! $context->lost; $i++ ) {
			$was_in_value = $context->in_value();
			$i           += $context->read( $html, $i );

			// Values inside svg are left out, so a URL there keeps its tag and is dropped as not text.
			if ( ! $was_in_value && $context->in_value() && ! $context->foreign ) {
				$quoted = 'value_unquoted' !== $context->state;
				$open   = array(
					'attribute' => $context->attribute,
					'start'     => $quoted ? $i + 1 : $i,
					'quoted'    => $quoted,
				);
			} elseif ( $was_in_value && ! $context->in_value() && null !== $open ) {
				$values[] = array(
					'attribute' => $open['attribute'],
					'start'     => $open['start'],
					'length'    => $i - $open['start'],
					'quoted'    => $open['quoted'],
				);
				$open     = null;
			}
		}

		return $values;
	}

	/**
	 * Whether text inserted here is shown or stored as text: in element content, textarea or title content, a comment,
	 * or a quoted text attribute, outside svg and before any markup this reader does not follow.
	 *
	 * @return bool
	 */
	private function keeps_text(): bool {
		if ( $this->lost || $this->foreign ) {
			return false;
		}

		if ( in_array( $this->state, array( 'data', 'comment', 'bogus_comment' ), true ) ) {
			return true;
		}

		if ( 'raw_text' === $this->state ) {
			return in_array( $this->raw_element, self::ESCAPABLE_RAW_TEXT_ELEMENTS, true );
		}

		return in_array( $this->state, array( 'value_double', 'value_single' ), true ) && preg_match( self::TEXT_ATTRIBUTES, $this->attribute );
	}

	/**
	 * Whether an attribute value is being read.
	 *
	 * @return bool
	 */
	private function in_value(): bool {
		return in_array( $this->state, array( 'value_double', 'value_single', 'value_unquoted' ), true );
	}

	/**
	 * Read one character in the current state.
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the character.
	 * @return int Characters after it that were read too.
	 */
	private function read( string $html, int $i ): int {
		switch ( $this->state ) {
			case 'data':
				return $this->read_data( $html, $i );
			case 'comment':
				return $this->read_comment( $html, $i );
			case 'bogus_comment':
			case 'cdata':
				return $this->read_to_section_end( $html, $i );
			case 'raw_text':
				return $this->read_raw_text( $html, $i );
			case 'value_double':
			case 'value_single':
				$this->read_quoted_value( $html[ $i ] );
				return 0;
		}

		$this->read_tag( $html[ $i ] );

		return 0;
	}

	/**
	 * Read a bogus comment until ">", or a CDATA section until "]]>".
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the character.
	 * @return int Characters after it that were read too.
	 */
	private function read_to_section_end( string $html, int $i ): int {
		$end = 'cdata' === $this->state ? ']]>' : '>';

		if ( substr( $html, $i, strlen( $end ) ) !== $end ) {
			return 0;
		}

		$this->state = 'data';

		return strlen( $end ) - 1;
	}

	/**
	 * Read element content, where "<" can open a tag or a comment.
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the character.
	 * @return int Characters after it that were read too.
	 */
	private function read_data( string $html, int $i ): int {
		if ( '<' !== $html[ $i ] ) {
			return 0;
		}

		$next = $html[ $i + 1 ] ?? '';

		if ( '!' === $next ) {
			return $this->read_markup_declaration( $html, $i );
		}

		if ( '?' === $next ) {
			$this->state = 'bogus_comment';
			return 0;
		}

		if ( '/' === $next ) {
			$this->state = ctype_alpha( $html[ $i + 2 ] ?? '' ) ? $this->open_tag( true ) : 'bogus_comment';
			return 1;
		}

		$this->state = ctype_alpha( $next ) ? $this->open_tag( false ) : 'data';

		return 0;
	}

	/**
	 * Read "<!": a comment, a CDATA section in foreign content, or a bogus comment.
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the "<".
	 * @return int Characters after it that were read too.
	 */
	private function read_markup_declaration( string $html, int $i ): int {
		if ( '--' === substr( $html, $i + 2, 2 ) ) {
			// "<!-->" and "<!--->" end the comment they open.
			foreach ( array( '>', '->' ) as $end ) {
				if ( substr( $html, $i + 4, strlen( $end ) ) === $end ) {
					return 3 + strlen( $end );
				}
			}

			$this->state = 'comment';
			return 3;
		}

		if ( $this->foreign && '[CDATA[' === substr( $html, $i + 2, 7 ) ) {
			$this->state = 'cdata';
			return 8;
		}

		$this->state = 'bogus_comment';

		return 0;
	}

	/**
	 * Start reading a tag name.
	 *
	 * @param bool $closing Whether it is an end tag.
	 * @return string The new state.
	 */
	private function open_tag( bool $closing ): string {
		$this->tag          = '';
		$this->closing      = $closing;
		$this->self_closing = false;

		return 'tag_name';
	}

	/**
	 * Read a comment until "-->" or "--!>".
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the character.
	 * @return int Characters after it that were read too.
	 */
	private function read_comment( string $html, int $i ): int {
		foreach ( array( '-->', '--!>' ) as $end ) {
			if ( substr( $html, $i, strlen( $end ) ) === $end ) {
				$this->state = 'data';
				return strlen( $end ) - 1;
			}
		}

		return 0;
	}

	/**
	 * Read raw text until the end tag of its element.
	 *
	 * @param string $html HTML being read.
	 * @param int    $i    Offset of the character.
	 * @return int Characters after it that were read too.
	 */
	private function read_raw_text( string $html, int $i ): int {
		// Script escape states can hide the end tag, and they are not followed.
		if ( 'script' === $this->raw_element && '<!--' === substr( $html, $i, 4 ) ) {
			$this->lost = true;
		}

		$end   = '</' . $this->raw_element;
		$after = $html[ $i + strlen( $end ) ] ?? '';

		if ( 'plaintext' === $this->raw_element || 0 !== strncasecmp( substr( $html, $i, strlen( $end ) ), $end, strlen( $end ) ) || ! $this->ends_tag_name( $after ) ) {
			return 0;
		}

		$this->state = $this->open_tag( true );

		return 1;
	}

	/**
	 * Read a quoted attribute value until its closing quote.
	 *
	 * @param string $char Current character.
	 * @return void
	 */
	private function read_quoted_value( string $char ): void {
		if ( ( 'value_double' === $this->state ? '"' : "'" ) === $char ) {
			$this->state = 'before_attribute';
		}
	}

	/**
	 * Read a character inside a tag: its name, attribute names and unquoted values.
	 *
	 * @param string $char Current character.
	 * @return void
	 */
	private function read_tag( string $char ): void {
		if ( '>' === $char ) {
			$this->close_tag();
		} elseif ( $this->is_space( $char ) ) {
			$this->self_closing = false;
			$this->state        = in_array( $this->state, array( 'attribute_name', 'after_attribute_name' ), true ) ? 'after_attribute_name' : $this->state;
			$this->state        = in_array( $this->state, array( 'tag_name', 'value_unquoted' ), true ) ? 'before_attribute' : $this->state;
		} else {
			// A "/" that starts or sits in an unquoted value is part of the value.
			$this->self_closing = '/' === $char && ! in_array( $this->state, array( 'before_value', 'value_unquoted' ), true );
			$this->read_tag_char( $char );
		}
	}

	/**
	 * Whether a character is white space to the HTML tokenizer.
	 *
	 * @param string $char Character, or an empty string past the end.
	 * @return bool
	 */
	private function is_space( string $char ): bool {
		return '' !== $char && false !== strpos( self::WHITESPACE, $char );
	}

	/**
	 * Whether a character after "</name" makes it an end tag of that name.
	 *
	 * @param string $char Character, or an empty string past the end.
	 * @return bool
	 */
	private function ends_tag_name( string $char ): bool {
		return '/' === $char || '>' === $char || $this->is_space( $char );
	}

	/**
	 * Read a character inside a tag that is neither ">" nor white space.
	 *
	 * @param string $char Current character.
	 * @return void
	 */
	private function read_tag_char( string $char ): void {
		switch ( $this->state ) {
			case 'tag_name':
				$this->state = '/' === $char ? 'before_attribute' : $this->state;
				$this->tag  .= '/' === $char ? '' : strtolower( $char );
				return;
			case 'attribute_name':
				$this->read_attribute_name_char( $char );
				return;
			case 'before_value':
				$this->read_value_start( $char );
				return;
			case 'value_unquoted':
				return;
		}

		if ( '/' === $char ) {
			$this->state = 'before_attribute';
		} elseif ( '=' === $char && 'after_attribute_name' === $this->state ) {
			$this->state = 'before_value';
		} else {
			$this->state     = 'attribute_name';
			$this->attribute = strtolower( $char );
		}
	}

	/**
	 * Read a character of an attribute name.
	 *
	 * @param string $char Current character.
	 * @return void
	 */
	private function read_attribute_name_char( string $char ): void {
		if ( '=' === $char ) {
			$this->state = 'before_value';
		} elseif ( '/' === $char ) {
			$this->state = 'before_attribute';
		} else {
			$this->attribute .= strtolower( $char );
		}
	}

	/**
	 * Read the first character of an attribute value.
	 *
	 * @param string $char Current character.
	 * @return void
	 */
	private function read_value_start( string $char ): void {
		$quotes = array(
			'"' => 'value_double',
			"'" => 'value_single',
		);

		$this->state = $quotes[ $char ] ?? 'value_unquoted';
	}

	/**
	 * Finish a tag; a start tag of a raw text element outside svg starts raw text.
	 *
	 * @return void
	 */
	private function close_tag(): void {
		$this->track_open_elements();

		$raw_text = ! $this->closing && ! $this->foreign && in_array( $this->tag, self::RAW_TEXT_ELEMENTS, true );

		$this->raw_element = $raw_text ? $this->tag : '';
		$this->state       = $raw_text ? 'raw_text' : 'data';
	}

	/**
	 * Follow the open svg elements, and give up at markup whose parsing is not followed.
	 *
	 * @return void
	 */
	private function track_open_elements(): void {
		if ( ! $this->closing && in_array( $this->tag, self::UNMODELED_ELEMENTS, true ) ) {
			$this->lost = true;
			return;
		}

		if ( ! $this->foreign && 'svg' !== $this->tag ) {
			return;
		}

		if ( $this->closing ) {
			$this->close_svg_element();
		} else {
			$this->open_svg_element();
		}
	}

	/**
	 * Close the innermost open svg element; only its own end tag is followed.
	 *
	 * @return void
	 */
	private function close_svg_element(): void {
		$this->lost = $this->lost || end( $this->foreign ) !== $this->tag;

		array_pop( $this->foreign );
	}

	/**
	 * Open an svg element, giving up at one whose content is not parsed like ordinary markup.
	 *
	 * @return void
	 */
	private function open_svg_element(): void {
		$this->lost = $this->lost || ! in_array( $this->tag, self::SVG_ELEMENTS, true );

		if ( ! $this->self_closing ) {
			$this->foreign[] = $this->tag;
		}
	}
}
