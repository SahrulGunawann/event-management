<?php


namespace Google\Service\BinaryAuthorization;

class ListAttestorsResponse extends \Google\Collection
{
  protected $collection_key = 'attestors';
  protected $attestorsType = Attestor::class;
  protected $attestorsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAttestors($attestors)
  {
    $this->attestors = $attestors;
  }
  
  public function getAttestors()
  {
    return $this->attestors;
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


class_alias(ListAttestorsResponse::class, 'Google_Service_BinaryAuthorization_ListAttestorsResponse');
