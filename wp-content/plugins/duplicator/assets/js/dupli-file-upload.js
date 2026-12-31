/**
 * Drag and drop file uploader with optional chunked upload.
 *
 * Usage: $(el).dupliFileUpload(options) to create it, then $(el).dupliFileUpload('enable' | 'disable' | 'abort').
 * Events triggered on the element: uploadstart [files], filestart [file], fileprogress [file, percent, progressEvent],
 * filecomplete [file, responseText], fileerror [file, error], uploadcomplete.
 */
import $ from 'jquery';

const DATA_KEY = 'dupliFileUpload';

const DEFAULTS = {
    action: '',
    postData: {},
    postKey: 'file',
    chunked: false,
    chunkSize: 100, // kB
    maxSize: 5242880,
    label: '',
    leave: '',
};

class DupliFileUpload {
    constructor($el, options) {
        this.$el = $el;
        this.options = $.extend({}, DEFAULTS, options);
        this.disabled = false;
        this.current = null;
        this.onBeforeUnload = (e) => {
            e.preventDefault();
            e.returnValue = this.options.leave;
            return this.options.leave;
        };

        this.$el.addClass('dupli-file-upload');
        this.$target = $('<div class="dupli-file-upload-target"></div>').html(this.options.label).appendTo(this.$el);
        this.$input = $('<input type="file" class="dupli-file-upload-input">').appendTo(this.$el);

        this.$target.on('click', (e) => {
            e.preventDefault();
            if (!this.disabled) {
                this.$input.trigger('click');
            }
        });
        this.$input.on('change', () => {
            this.handleFiles(this.$input[0].files);
            this.$input.val('');
        });
        this.$el.on('dragenter dragover', (e) => {
            e.preventDefault();
            this.$el.addClass('dupli-file-upload-dropping');
        });
        this.$el.on('dragleave', (e) => {
            e.preventDefault();
            this.$el.removeClass('dupli-file-upload-dropping');
        });
        this.$el.on('drop', (e) => {
            e.preventDefault();
            this.$el.removeClass('dupli-file-upload-dropping');
            this.handleFiles(e.originalEvent.dataTransfer.files);
        });
    }

    enable() {
        this.disabled = false;
        this.$el.removeClass('dupli-file-upload-disabled');
        this.$input.prop('disabled', false);
    }

    disable() {
        this.disabled = true;
        this.$el.addClass('dupli-file-upload-disabled');
        this.$input.prop('disabled', true);
    }

    abort() {
        if (this.current === null) {
            return;
        }
        if (this.current.xhr) {
            this.current.xhr.abort();
        } else {
            this.fail(this.current, 'abort');
        }
    }

    handleFiles(files) {
        if (this.disabled || this.current !== null || !files || files.length === 0) {
            return;
        }

        const file = {
            file: files[0],
            name: files[0].name,
            size: files[0].size,
            xhr: null,
            done: false,
        };
        this.current = file;
        window.addEventListener('beforeunload', this.onBeforeUnload);

        this.$el.trigger('uploadstart', [[file]]);
        if (this.current !== file) {
            // A start handler aborted the upload.
            return;
        }

        if (file.size >= this.options.maxSize) {
            this.fail(file, 'size');
        } else if (this.options.chunked) {
            file.chunkSize = 1024 * this.options.chunkSize;
            file.totalChunks = Math.max(1, Math.ceil(file.size / file.chunkSize));
            file.currentChunk = 0;
            this.$el.trigger('filestart', [file]);
            this.sendChunk(file);
        } else {
            this.$el.trigger('filestart', [file]);
            this.send(file, this.formData(file.file, file.name), (e) => {
                const percent = e.lengthComputable ? Math.ceil((e.loaded / e.total) * 100) : 0;
                this.$el.trigger('fileprogress', [file, percent, e]);
            }, (response) => this.complete(file, response));
        }
    }

    sendChunk(file) {
        const start = file.chunkSize * file.currentChunk;
        const end = Math.min(start + file.chunkSize, file.size);
        const formData = this.formData(file.file.slice(start, end), file.name);
        formData.append('chunks', file.totalChunks);
        formData.append('chunk', file.currentChunk);

        this.send(file, formData, null, (response) => {
            file.currentChunk++;
            this.$el.trigger('fileprogress', [file, Math.ceil((file.currentChunk / file.totalChunks) * 100)]);

            // Stop on a refused chunk: the remaining chunks would build a corrupted archive.
            if (file.currentChunk < file.totalChunks && !isFailureResponse(response)) {
                this.sendChunk(file);
            } else {
                this.complete(file, response);
            }
        });
    }

    formData(blob, name) {
        const formData = new FormData();
        formData.append(this.options.postKey, blob, name);
        $.each(this.options.postData, (key, value) => formData.append(key, value));
        return formData;
    }

    send(file, formData, onProgress, onSuccess) {
        const xhr = new XMLHttpRequest();
        file.xhr = xhr;
        xhr.open('POST', this.options.action);
        if (onProgress) {
            xhr.upload.addEventListener('progress', onProgress);
        }
        xhr.addEventListener('load', () => {
            if (xhr.status >= 200 && xhr.status < 300) {
                onSuccess(xhr.responseText);
            } else {
                this.fail(file, xhr.statusText || 'error');
            }
        });
        xhr.addEventListener('error', () => this.fail(file, 'error'));
        xhr.addEventListener('abort', () => this.fail(file, 'abort'));
        xhr.send(formData);
    }

    complete(file, response) {
        if (file.done) {
            return;
        }
        file.done = true;
        this.$el.trigger('filecomplete', [file, response]);
        this.finish();
    }

    fail(file, error) {
        if (file.done) {
            return;
        }
        file.done = true;
        this.$el.trigger('fileerror', [file, error]);
        this.finish();
    }

    finish() {
        this.current = null;
        window.removeEventListener('beforeunload', this.onBeforeUnload);
        this.$el.trigger('uploadcomplete');
    }
}

function isFailureResponse(response) {
    try {
        return JSON.parse(response).success === false;
    } catch (e) {
        return false;
    }
}

$.fn.dupliFileUpload = function (optionsOrMethod) {
    return this.each(function () {
        const $el = $(this);
        const instance = $el.data(DATA_KEY);

        if (typeof optionsOrMethod === 'string') {
            if (instance && ['enable', 'disable', 'abort'].includes(optionsOrMethod)) {
                instance[optionsOrMethod]();
            }
            return;
        }
        if (!instance) {
            $el.data(DATA_KEY, new DupliFileUpload($el, optionsOrMethod));
        }
    });
};
