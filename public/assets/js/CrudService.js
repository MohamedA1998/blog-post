class CrudService {
    constructor(options) {
        this.baseUrl = options.baseUrl;
    }


    index(successCallback, errorCallback){
        $.ajax({
            url: `${this.baseUrl}`,
            method: 'GET',
            success: successCallback,
            error: errorCallback
        });
    }

    create(data, successCallback, errorCallback) {
        $.ajax({
            url: this.baseUrl,
            method: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: successCallback,
            error: errorCallback
        });
    }

    show(successCallback, errorCallback) {
        $.ajax({
            url: `${this.baseUrl}`,
            method: 'GET',
            success: successCallback,
            error: errorCallback
        });
    }

    update(data, successCallback, errorCallback) {
        data.append('_method', 'PATCH');
        $.ajax({
            url: `${this.baseUrl}`,
            method: 'POST',
            data: data,
            processData: false,
            contentType: false,
            success: successCallback,
            error: errorCallback
        });
    }

    delete(successCallback, errorCallback) {
        $.ajax({
            url: `${this.baseUrl}`,
            method: 'DELETE',
            success: successCallback,
            error: errorCallback
        });
    }
}
