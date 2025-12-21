<?php


namespace Google\Service\Vault;

class ListMattersResponse extends \Google\Collection
{
  protected $collection_key = 'matters';
  protected $mattersType = Matter::class;
  protected $mattersDataType = 'array';
  
  public $nextPageToken;

  
  public function setMatters($matters)
  {
    $this->matters = $matters;
  }
  
  public function getMatters()
  {
    return $this->matters;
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


class_alias(ListMattersResponse::class, 'Google_Service_Vault_ListMattersResponse');
