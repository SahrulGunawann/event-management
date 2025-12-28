<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1betaAccountSummary extends \Google\Collection
{
  protected $collection_key = 'propertySummaries';
  
  public $account;
  
  public $displayName;
  
  public $name;
  protected $propertySummariesType = GoogleAnalyticsAdminV1betaPropertySummary::class;
  protected $propertySummariesDataType = 'array';

  
  public function setAccount($account)
  {
    $this->account = $account;
  }
  
  public function getAccount()
  {
    return $this->account;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPropertySummaries($propertySummaries)
  {
    $this->propertySummaries = $propertySummaries;
  }
  
  public function getPropertySummaries()
  {
    return $this->propertySummaries;
  }
}


class_alias(GoogleAnalyticsAdminV1betaAccountSummary::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1betaAccountSummary');
