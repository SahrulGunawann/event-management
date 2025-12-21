<?php


namespace Google\Service\Dfareporting;

class CreativeFieldValuesListResponse extends \Google\Collection
{
  protected $collection_key = 'creativeFieldValues';
  protected $creativeFieldValuesType = CreativeFieldValue::class;
  protected $creativeFieldValuesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCreativeFieldValues($creativeFieldValues)
  {
    $this->creativeFieldValues = $creativeFieldValues;
  }
  
  public function getCreativeFieldValues()
  {
    return $this->creativeFieldValues;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(CreativeFieldValuesListResponse::class, 'Google_Service_Dfareporting_CreativeFieldValuesListResponse');
