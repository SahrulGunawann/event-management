<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KAnonymityConfig extends \Google\Collection
{
  protected $collection_key = 'quasiIds';
  protected $entityIdType = GooglePrivacyDlpV2EntityId::class;
  protected $entityIdDataType = '';
  protected $quasiIdsType = GooglePrivacyDlpV2FieldId::class;
  protected $quasiIdsDataType = 'array';

  
  public function setEntityId(GooglePrivacyDlpV2EntityId $entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setQuasiIds($quasiIds)
  {
    $this->quasiIds = $quasiIds;
  }
  
  public function getQuasiIds()
  {
    return $this->quasiIds;
  }
}


class_alias(GooglePrivacyDlpV2KAnonymityConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2KAnonymityConfig');
