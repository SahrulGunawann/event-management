<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DataProfileFinding extends \Google\Model
{
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_UNSPECIFIED = 'RESOURCE_VISIBILITY_UNSPECIFIED';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_PUBLIC = 'RESOURCE_VISIBILITY_PUBLIC';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_INCONCLUSIVE = 'RESOURCE_VISIBILITY_INCONCLUSIVE';
  
  public const RESOURCE_VISIBILITY_RESOURCE_VISIBILITY_RESTRICTED = 'RESOURCE_VISIBILITY_RESTRICTED';
  
  public $dataProfileResourceName;
  protected $dataSourceTypeType = GooglePrivacyDlpV2DataSourceType::class;
  protected $dataSourceTypeDataType = '';
  
  public $findingId;
  
  public $fullResourceName;
  protected $infotypeType = GooglePrivacyDlpV2InfoType::class;
  protected $infotypeDataType = '';
  protected $locationType = GooglePrivacyDlpV2DataProfileFindingLocation::class;
  protected $locationDataType = '';
  
  public $quote;
  protected $quoteInfoType = GooglePrivacyDlpV2QuoteInfo::class;
  protected $quoteInfoDataType = '';
  
  public $resourceVisibility;
  
  public $timestamp;

  
  public function setDataProfileResourceName($dataProfileResourceName)
  {
    $this->dataProfileResourceName = $dataProfileResourceName;
  }
  
  public function getDataProfileResourceName()
  {
    return $this->dataProfileResourceName;
  }
  
  public function setDataSourceType(GooglePrivacyDlpV2DataSourceType $dataSourceType)
  {
    $this->dataSourceType = $dataSourceType;
  }
  
  public function getDataSourceType()
  {
    return $this->dataSourceType;
  }
  
  public function setFindingId($findingId)
  {
    $this->findingId = $findingId;
  }
  
  public function getFindingId()
  {
    return $this->findingId;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setInfotype(GooglePrivacyDlpV2InfoType $infotype)
  {
    $this->infotype = $infotype;
  }
  
  public function getInfotype()
  {
    return $this->infotype;
  }
  
  public function setLocation(GooglePrivacyDlpV2DataProfileFindingLocation $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setQuote($quote)
  {
    $this->quote = $quote;
  }
  
  public function getQuote()
  {
    return $this->quote;
  }
  
  public function setQuoteInfo(GooglePrivacyDlpV2QuoteInfo $quoteInfo)
  {
    $this->quoteInfo = $quoteInfo;
  }
  
  public function getQuoteInfo()
  {
    return $this->quoteInfo;
  }
  
  public function setResourceVisibility($resourceVisibility)
  {
    $this->resourceVisibility = $resourceVisibility;
  }
  
  public function getResourceVisibility()
  {
    return $this->resourceVisibility;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(GooglePrivacyDlpV2DataProfileFinding::class, 'Google_Service_DLP_GooglePrivacyDlpV2DataProfileFinding');
