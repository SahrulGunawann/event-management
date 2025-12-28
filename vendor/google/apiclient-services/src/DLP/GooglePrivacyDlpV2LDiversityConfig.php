<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2LDiversityConfig extends \Google\Collection
{
  protected $collection_key = 'quasiIds';
  protected $quasiIdsType = GooglePrivacyDlpV2FieldId::class;
  protected $quasiIdsDataType = 'array';
  protected $sensitiveAttributeType = GooglePrivacyDlpV2FieldId::class;
  protected $sensitiveAttributeDataType = '';

  
  public function setQuasiIds($quasiIds)
  {
    $this->quasiIds = $quasiIds;
  }
  
  public function getQuasiIds()
  {
    return $this->quasiIds;
  }
  
  public function setSensitiveAttribute(GooglePrivacyDlpV2FieldId $sensitiveAttribute)
  {
    $this->sensitiveAttribute = $sensitiveAttribute;
  }
  
  public function getSensitiveAttribute()
  {
    return $this->sensitiveAttribute;
  }
}


class_alias(GooglePrivacyDlpV2LDiversityConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2LDiversityConfig');
