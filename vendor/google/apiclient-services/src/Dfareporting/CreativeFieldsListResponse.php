<?php


namespace Google\Service\Dfareporting;

class CreativeFieldsListResponse extends \Google\Collection
{
  protected $collection_key = 'creativeFields';
  protected $creativeFieldsType = CreativeField::class;
  protected $creativeFieldsDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCreativeFields($creativeFields)
  {
    $this->creativeFields = $creativeFields;
  }
  
  public function getCreativeFields()
  {
    return $this->creativeFields;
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


class_alias(CreativeFieldsListResponse::class, 'Google_Service_Dfareporting_CreativeFieldsListResponse');
