<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV5FullHash extends \Google\Collection
{
  protected $collection_key = 'fullHashDetails';
  
  public $fullHash;
  protected $fullHashDetailsType = GoogleSecuritySafebrowsingV5FullHashFullHashDetail::class;
  protected $fullHashDetailsDataType = 'array';

  
  public function setFullHash($fullHash)
  {
    $this->fullHash = $fullHash;
  }
  
  public function getFullHash()
  {
    return $this->fullHash;
  }
  
  public function setFullHashDetails($fullHashDetails)
  {
    $this->fullHashDetails = $fullHashDetails;
  }
  
  public function getFullHashDetails()
  {
    return $this->fullHashDetails;
  }
}


class_alias(GoogleSecuritySafebrowsingV5FullHash::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV5FullHash');
