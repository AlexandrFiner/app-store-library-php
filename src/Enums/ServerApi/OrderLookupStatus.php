<?php

namespace AppStoreLibrary\Enums\ServerApi;

/**
 * A value that indicates whether the order ID in the request is valid for your app.
 * @link https://developer.apple.com/documentation/appstoreserverapi/orderlookupstatus
 */
enum OrderLookupStatus: int
{
    /** The order ID is valid. */
    case Valid = 0;
    /** The order ID is invalid. */
    case Invalid = 1;
}
