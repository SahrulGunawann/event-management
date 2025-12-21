<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2Key extends \Google\Collection
{
  protected $collection_key = 'path';
  protected $partitionIdType = GooglePrivacyDlpV2PartitionId::class;
  protected $partitionIdDataType = '';
  protected $pathType = GooglePrivacyDlpV2PathElement::class;
  protected $pathDataType = 'array';

  
  public function setPartitionId(GooglePrivacyDlpV2PartitionId $partitionId)
  {
    $this->partitionId = $partitionId;
  }
  
  public function getPartitionId()
  {
    return $this->partitionId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GooglePrivacyDlpV2Key::class, 'Google_Service_DLP_GooglePrivacyDlpV2Key');
