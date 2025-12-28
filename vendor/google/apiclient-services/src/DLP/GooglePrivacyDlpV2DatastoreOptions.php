<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2DatastoreOptions extends \Google\Model
{
  protected $kindType = GooglePrivacyDlpV2KindExpression::class;
  protected $kindDataType = '';
  protected $partitionIdType = GooglePrivacyDlpV2PartitionId::class;
  protected $partitionIdDataType = '';

  
  public function setKind(GooglePrivacyDlpV2KindExpression $kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPartitionId(GooglePrivacyDlpV2PartitionId $partitionId)
  {
    $this->partitionId = $partitionId;
  }
  
  public function getPartitionId()
  {
    return $this->partitionId;
  }
}


class_alias(GooglePrivacyDlpV2DatastoreOptions::class, 'Google_Service_DLP_GooglePrivacyDlpV2DatastoreOptions');
