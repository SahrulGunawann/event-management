<?php


namespace Google\Service\CloudBillingBudget;

class GoogleCloudBillingBudgetsV1ListBudgetsResponse extends \Google\Collection
{
  protected $collection_key = 'budgets';
  protected $budgetsType = GoogleCloudBillingBudgetsV1Budget::class;
  protected $budgetsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBudgets($budgets)
  {
    $this->budgets = $budgets;
  }
  
  public function getBudgets()
  {
    return $this->budgets;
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


class_alias(GoogleCloudBillingBudgetsV1ListBudgetsResponse::class, 'Google_Service_CloudBillingBudget_GoogleCloudBillingBudgetsV1ListBudgetsResponse');
