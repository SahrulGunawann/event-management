<?php


namespace Google\Service\MyBusinessVerifications;

class ListVerificationsResponse extends \Google\Collection
{
  protected $collection_key = 'verifications';
  
  public $nextPageToken;
  protected $verificationsType = Verification::class;
  protected $verificationsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setVerifications($verifications)
  {
    $this->verifications = $verifications;
  }
  
  public function getVerifications()
  {
    return $this->verifications;
  }
}


class_alias(ListVerificationsResponse::class, 'Google_Service_MyBusinessVerifications_ListVerificationsResponse');
