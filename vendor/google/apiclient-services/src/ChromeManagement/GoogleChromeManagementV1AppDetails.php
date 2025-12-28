<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1AppDetails extends \Google\Model
{
  
  public const TYPE_APP_ITEM_TYPE_UNSPECIFIED = 'APP_ITEM_TYPE_UNSPECIFIED';
  
  public const TYPE_CHROME = 'CHROME';
  
  public const TYPE_ANDROID = 'ANDROID';
  
  public const TYPE_WEB = 'WEB';
  protected $androidAppInfoType = GoogleChromeManagementV1AndroidAppInfo::class;
  protected $androidAppInfoDataType = '';
  
  public $appId;
  protected $chromeAppInfoType = GoogleChromeManagementV1ChromeAppInfo::class;
  protected $chromeAppInfoDataType = '';
  
  public $description;
  
  public $detailUri;
  
  public $displayName;
  
  public $firstPublishTime;
  
  public $homepageUri;
  
  public $iconUri;
  
  public $isPaidApp;
  
  public $latestPublishTime;
  
  public $name;
  
  public $privacyPolicyUri;
  
  public $publisher;
  
  public $reviewNumber;
  
  public $reviewRating;
  
  public $revisionId;
  protected $serviceErrorType = GoogleRpcStatus::class;
  protected $serviceErrorDataType = '';
  
  public $type;

  
  public function setAndroidAppInfo(GoogleChromeManagementV1AndroidAppInfo $androidAppInfo)
  {
    $this->androidAppInfo = $androidAppInfo;
  }
  
  public function getAndroidAppInfo()
  {
    return $this->androidAppInfo;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setChromeAppInfo(GoogleChromeManagementV1ChromeAppInfo $chromeAppInfo)
  {
    $this->chromeAppInfo = $chromeAppInfo;
  }
  
  public function getChromeAppInfo()
  {
    return $this->chromeAppInfo;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDetailUri($detailUri)
  {
    $this->detailUri = $detailUri;
  }
  
  public function getDetailUri()
  {
    return $this->detailUri;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirstPublishTime($firstPublishTime)
  {
    $this->firstPublishTime = $firstPublishTime;
  }
  
  public function getFirstPublishTime()
  {
    return $this->firstPublishTime;
  }
  
  public function setHomepageUri($homepageUri)
  {
    $this->homepageUri = $homepageUri;
  }
  
  public function getHomepageUri()
  {
    return $this->homepageUri;
  }
  
  public function setIconUri($iconUri)
  {
    $this->iconUri = $iconUri;
  }
  
  public function getIconUri()
  {
    return $this->iconUri;
  }
  
  public function setIsPaidApp($isPaidApp)
  {
    $this->isPaidApp = $isPaidApp;
  }
  
  public function getIsPaidApp()
  {
    return $this->isPaidApp;
  }
  
  public function setLatestPublishTime($latestPublishTime)
  {
    $this->latestPublishTime = $latestPublishTime;
  }
  
  public function getLatestPublishTime()
  {
    return $this->latestPublishTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivacyPolicyUri($privacyPolicyUri)
  {
    $this->privacyPolicyUri = $privacyPolicyUri;
  }
  
  public function getPrivacyPolicyUri()
  {
    return $this->privacyPolicyUri;
  }
  
  public function setPublisher($publisher)
  {
    $this->publisher = $publisher;
  }
  
  public function getPublisher()
  {
    return $this->publisher;
  }
  
  public function setReviewNumber($reviewNumber)
  {
    $this->reviewNumber = $reviewNumber;
  }
  
  public function getReviewNumber()
  {
    return $this->reviewNumber;
  }
  
  public function setReviewRating($reviewRating)
  {
    $this->reviewRating = $reviewRating;
  }
  
  public function getReviewRating()
  {
    return $this->reviewRating;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setServiceError(GoogleRpcStatus $serviceError)
  {
    $this->serviceError = $serviceError;
  }
  
  public function getServiceError()
  {
    return $this->serviceError;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleChromeManagementV1AppDetails::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1AppDetails');
