<?php


namespace Google\Service\ShoppingContent;

class AccountIssue extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = Action::class;
  protected $actionsDataType = 'array';
  protected $impactType = AccountIssueImpact::class;
  protected $impactDataType = '';
  
  public $prerenderedContent;
  
  public $prerenderedOutOfCourtDisputeSettlement;
  
  public $title;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setImpact(AccountIssueImpact $impact)
  {
    $this->impact = $impact;
  }
  
  public function getImpact()
  {
    return $this->impact;
  }
  
  public function setPrerenderedContent($prerenderedContent)
  {
    $this->prerenderedContent = $prerenderedContent;
  }
  
  public function getPrerenderedContent()
  {
    return $this->prerenderedContent;
  }
  
  public function setPrerenderedOutOfCourtDisputeSettlement($prerenderedOutOfCourtDisputeSettlement)
  {
    $this->prerenderedOutOfCourtDisputeSettlement = $prerenderedOutOfCourtDisputeSettlement;
  }
  
  public function getPrerenderedOutOfCourtDisputeSettlement()
  {
    return $this->prerenderedOutOfCourtDisputeSettlement;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(AccountIssue::class, 'Google_Service_ShoppingContent_AccountIssue');
