<?php


namespace Google\Service\Dfareporting;

class CreativesListResponse extends \Google\Collection
{
  protected $collection_key = 'creatives';
  protected $creativesType = Creative::class;
  protected $creativesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setCreatives($creatives)
  {
    $this->creatives = $creatives;
  }
  
  public function getCreatives()
  {
    return $this->creatives;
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


class_alias(CreativesListResponse::class, 'Google_Service_Dfareporting_CreativesListResponse');
