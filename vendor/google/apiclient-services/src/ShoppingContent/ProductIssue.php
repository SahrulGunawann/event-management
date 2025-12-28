<?php


namespace Google\Service\ShoppingContent;

class ProductIssue extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = Action::class;
  protected $actionsDataType = 'array';
  protected $impactType = ProductIssueImpact::class;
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
  
  public function setImpact(ProductIssueImpact $impact)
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


class_alias(ProductIssue::class, 'Google_Service_ShoppingContent_ProductIssue');
