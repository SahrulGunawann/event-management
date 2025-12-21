<?php


namespace Google\Service\Bigquery;

class DatasetTags extends \Google\Model
{
  
  public $tagKey;
  
  public $tagValue;

  
  public function setTagKey($tagKey)
  {
    $this->tagKey = $tagKey;
  }
  
  public function getTagKey()
  {
    return $this->tagKey;
  }
  
  public function setTagValue($tagValue)
  {
    $this->tagValue = $tagValue;
  }
  
  public function getTagValue()
  {
    return $this->tagValue;
  }
}


class_alias(DatasetTags::class, 'Google_Service_Bigquery_DatasetTags');
