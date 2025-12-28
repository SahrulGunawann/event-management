<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2FindingLimits extends \Google\Collection
{
  protected $collection_key = 'maxFindingsPerInfoType';
  protected $maxFindingsPerInfoTypeType = GooglePrivacyDlpV2InfoTypeLimit::class;
  protected $maxFindingsPerInfoTypeDataType = 'array';
  
  public $maxFindingsPerItem;
  
  public $maxFindingsPerRequest;

  
  public function setMaxFindingsPerInfoType($maxFindingsPerInfoType)
  {
    $this->maxFindingsPerInfoType = $maxFindingsPerInfoType;
  }
  
  public function getMaxFindingsPerInfoType()
  {
    return $this->maxFindingsPerInfoType;
  }
  
  public function setMaxFindingsPerItem($maxFindingsPerItem)
  {
    $this->maxFindingsPerItem = $maxFindingsPerItem;
  }
  
  public function getMaxFindingsPerItem()
  {
    return $this->maxFindingsPerItem;
  }
  
  public function setMaxFindingsPerRequest($maxFindingsPerRequest)
  {
    $this->maxFindingsPerRequest = $maxFindingsPerRequest;
  }
  
  public function getMaxFindingsPerRequest()
  {
    return $this->maxFindingsPerRequest;
  }
}


class_alias(GooglePrivacyDlpV2FindingLimits::class, 'Google_Service_DLP_GooglePrivacyDlpV2FindingLimits');
