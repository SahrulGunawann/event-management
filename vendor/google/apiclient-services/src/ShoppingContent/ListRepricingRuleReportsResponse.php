<?php


namespace Google\Service\ShoppingContent;

class ListRepricingRuleReportsResponse extends \Google\Collection
{
  protected $collection_key = 'repricingRuleReports';
  
  public $nextPageToken;
  
  public $repricingRuleReports;
  protected $repricingRuleReportsType = RepricingRuleReport::class;
  protected $repricingRuleReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setRepricingRuleReports($repricingRuleReports)
  {
    $this->repricingRuleReports = $repricingRuleReports;
  }
  
  public function getRepricingRuleReports()
  {
    return $this->repricingRuleReports;
  }
}


class_alias(ListRepricingRuleReportsResponse::class, 'Google_Service_ShoppingContent_ListRepricingRuleReportsResponse');
