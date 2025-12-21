<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1DocumentShardInfo extends \Google\Model
{
  
  public $shardCount;
  
  public $shardIndex;
  
  public $textOffset;

  
  public function setShardCount($shardCount)
  {
    $this->shardCount = $shardCount;
  }
  
  public function getShardCount()
  {
    return $this->shardCount;
  }
  
  public function setShardIndex($shardIndex)
  {
    $this->shardIndex = $shardIndex;
  }
  
  public function getShardIndex()
  {
    return $this->shardIndex;
  }
  
  public function setTextOffset($textOffset)
  {
    $this->textOffset = $textOffset;
  }
  
  public function getTextOffset()
  {
    return $this->textOffset;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1DocumentShardInfo::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1DocumentShardInfo');
