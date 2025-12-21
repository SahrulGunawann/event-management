<?php


namespace Google\Service\AndroidManagement;

class ListEnterprisesResponse extends \Google\Collection
{
  protected $collection_key = 'enterprises';
  protected $enterprisesType = Enterprise::class;
  protected $enterprisesDataType = 'array';
  
  public $nextPageToken;

  
  public function setEnterprises($enterprises)
  {
    $this->enterprises = $enterprises;
  }
  
  public function getEnterprises()
  {
    return $this->enterprises;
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


class_alias(ListEnterprisesResponse::class, 'Google_Service_AndroidManagement_ListEnterprisesResponse');
