<?php


namespace Google\Service\FirebaseDynamicLinks;

class DynamicLinkWarning extends \Google\Model
{
  
  public const WARNING_CODE_CODE_UNSPECIFIED = 'CODE_UNSPECIFIED';
  
  public const WARNING_CODE_NOT_IN_PROJECT_ANDROID_PACKAGE_NAME = 'NOT_IN_PROJECT_ANDROID_PACKAGE_NAME';
  
  public const WARNING_CODE_NOT_INTEGER_ANDROID_PACKAGE_MIN_VERSION = 'NOT_INTEGER_ANDROID_PACKAGE_MIN_VERSION';
  
  public const WARNING_CODE_UNNECESSARY_ANDROID_PACKAGE_MIN_VERSION = 'UNNECESSARY_ANDROID_PACKAGE_MIN_VERSION';
  
  public const WARNING_CODE_NOT_URI_ANDROID_LINK = 'NOT_URI_ANDROID_LINK';
  
  public const WARNING_CODE_UNNECESSARY_ANDROID_LINK = 'UNNECESSARY_ANDROID_LINK';
  
  public const WARNING_CODE_NOT_URI_ANDROID_FALLBACK_LINK = 'NOT_URI_ANDROID_FALLBACK_LINK';
  
  public const WARNING_CODE_BAD_URI_SCHEME_ANDROID_FALLBACK_LINK = 'BAD_URI_SCHEME_ANDROID_FALLBACK_LINK';
  
  public const WARNING_CODE_NOT_IN_PROJECT_IOS_BUNDLE_ID = 'NOT_IN_PROJECT_IOS_BUNDLE_ID';
  
  public const WARNING_CODE_NOT_IN_PROJECT_IPAD_BUNDLE_ID = 'NOT_IN_PROJECT_IPAD_BUNDLE_ID';
  
  public const WARNING_CODE_UNNECESSARY_IOS_URL_SCHEME = 'UNNECESSARY_IOS_URL_SCHEME';
  
  public const WARNING_CODE_NOT_NUMERIC_IOS_APP_STORE_ID = 'NOT_NUMERIC_IOS_APP_STORE_ID';
  
  public const WARNING_CODE_UNNECESSARY_IOS_APP_STORE_ID = 'UNNECESSARY_IOS_APP_STORE_ID';
  
  public const WARNING_CODE_NOT_URI_IOS_FALLBACK_LINK = 'NOT_URI_IOS_FALLBACK_LINK';
  
  public const WARNING_CODE_BAD_URI_SCHEME_IOS_FALLBACK_LINK = 'BAD_URI_SCHEME_IOS_FALLBACK_LINK';
  
  public const WARNING_CODE_NOT_URI_IPAD_FALLBACK_LINK = 'NOT_URI_IPAD_FALLBACK_LINK';
  
  public const WARNING_CODE_BAD_URI_SCHEME_IPAD_FALLBACK_LINK = 'BAD_URI_SCHEME_IPAD_FALLBACK_LINK';
  
  public const WARNING_CODE_BAD_DEBUG_PARAM = 'BAD_DEBUG_PARAM';
  
  public const WARNING_CODE_BAD_AD_PARAM = 'BAD_AD_PARAM';
  
  public const WARNING_CODE_DEPRECATED_PARAM = 'DEPRECATED_PARAM';
  
  public const WARNING_CODE_UNRECOGNIZED_PARAM = 'UNRECOGNIZED_PARAM';
  
  public const WARNING_CODE_TOO_LONG_PARAM = 'TOO_LONG_PARAM';
  
  public const WARNING_CODE_NOT_URI_SOCIAL_IMAGE_LINK = 'NOT_URI_SOCIAL_IMAGE_LINK';
  
  public const WARNING_CODE_BAD_URI_SCHEME_SOCIAL_IMAGE_LINK = 'BAD_URI_SCHEME_SOCIAL_IMAGE_LINK';
  public const WARNING_CODE_NOT_URI_SOCIAL_URL = 'NOT_URI_SOCIAL_URL';
  public const WARNING_CODE_BAD_URI_SCHEME_SOCIAL_URL = 'BAD_URI_SCHEME_SOCIAL_URL';
  
  public const WARNING_CODE_LINK_LENGTH_TOO_LONG = 'LINK_LENGTH_TOO_LONG';
  
  public const WARNING_CODE_LINK_WITH_FRAGMENTS = 'LINK_WITH_FRAGMENTS';
  
  public const WARNING_CODE_NOT_MATCHING_IOS_BUNDLE_ID_AND_STORE_ID = 'NOT_MATCHING_IOS_BUNDLE_ID_AND_STORE_ID';
  
  public const WARNING_CODE_API_DEPRECATED = 'API_DEPRECATED';
  
  public $warningCode;
  
  public $warningDocumentLink;
  
  public $warningMessage;

  
  public function setWarningCode($warningCode)
  {
    $this->warningCode = $warningCode;
  }
  
  public function getWarningCode()
  {
    return $this->warningCode;
  }
  
  public function setWarningDocumentLink($warningDocumentLink)
  {
    $this->warningDocumentLink = $warningDocumentLink;
  }
  
  public function getWarningDocumentLink()
  {
    return $this->warningDocumentLink;
  }
  
  public function setWarningMessage($warningMessage)
  {
    $this->warningMessage = $warningMessage;
  }
  
  public function getWarningMessage()
  {
    return $this->warningMessage;
  }
}


class_alias(DynamicLinkWarning::class, 'Google_Service_FirebaseDynamicLinks_DynamicLinkWarning');
