<?php


namespace Google\Service\Dfareporting;

class BillingProfilesListResponse extends \Google\Collection
{
  protected $collection_key = 'billingProfiles';
  protected $billingProfilesType = BillingProfile::class;
  protected $billingProfilesDataType = 'array';
  
  public $kind;
  
  public $nextPageToken;

  
  public function setBillingProfiles($billingProfiles)
  {
    $this->billingProfiles = $billingProfiles;
  }
  
  public function getBillingProfiles()
  {
    return $this->billingProfiles;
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


class_alias(BillingProfilesListResponse::class, 'Google_Service_Dfareporting_BillingProfilesListResponse');
