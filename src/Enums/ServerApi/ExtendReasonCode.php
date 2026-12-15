<?php

namespace AppStoreLibrary\Enums\ServerApi;

/**
 * The code that represents the reason for the subscription-renewal-date extension.
 * @link https://developer.apple.com/documentation/appstoreserverapi/extendreasoncode
 */
enum ExtendReasonCode: int
{
    /** Undeclared; no information provided. */
    case Undeclared = 0;
    /** The renewal-date extension is for customer satisfaction. */
    case CustomerSatisfaction = 1;
    /** The renewal-date extension is for other reasons. */
    case OtherReasons = 2;
    /** The renewal-date extension is due to a service issue or outage. */
    case ServiceIssueOrOutage = 3;
}
