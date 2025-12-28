<?php


namespace Google\Service\AndroidPublisher;

class ExternalOfferDetails extends \Google\Model
{
  
  public const INSTALLED_APP_CATEGORY_EXTERNAL_OFFER_APP_CATEGORY_UNSPECIFIED = 'EXTERNAL_OFFER_APP_CATEGORY_UNSPECIFIED';
  
  public const INSTALLED_APP_CATEGORY_APP = 'APP';
  
  public const INSTALLED_APP_CATEGORY_GAME = 'GAME';
  
  public const LINK_TYPE_EXTERNAL_OFFER_LINK_TYPE_UNSPECIFIED = 'EXTERNAL_OFFER_LINK_TYPE_UNSPECIFIED';
  
  public const LINK_TYPE_LINK_TO_DIGITAL_CONTENT_OFFER = 'LINK_TO_DIGITAL_CONTENT_OFFER';
  
  public const LINK_TYPE_LINK_TO_APP_DOWNLOAD = 'LINK_TO_APP_DOWNLOAD';
  
  public $appDownloadEventExternalTransactionId;
  
  public $installedAppCategory;
  
  public $installedAppPackage;
  
  public $linkType;

  
  public function setAppDownloadEventExternalTransactionId($appDownloadEventExternalTransactionId)
  {
    $this->appDownloadEventExternalTransactionId = $appDownloadEventExternalTransactionId;
  }
  
  public function getAppDownloadEventExternalTransactionId()
  {
    return $this->appDownloadEventExternalTransactionId;
  }
  
  public function setInstalledAppCategory($installedAppCategory)
  {
    $this->installedAppCategory = $installedAppCategory;
  }
  
  public function getInstalledAppCategory()
  {
    return $this->installedAppCategory;
  }
  
  public function setInstalledAppPackage($installedAppPackage)
  {
    $this->installedAppPackage = $installedAppPackage;
  }
  
  public function getInstalledAppPackage()
  {
    return $this->installedAppPackage;
  }
  
  public function setLinkType($linkType)
  {
    $this->linkType = $linkType;
  }
  
  public function getLinkType()
  {
    return $this->linkType;
  }
}


class_alias(ExternalOfferDetails::class, 'Google_Service_AndroidPublisher_ExternalOfferDetails');
