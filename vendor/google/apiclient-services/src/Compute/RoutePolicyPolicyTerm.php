<?php


namespace Google\Service\Compute;

class RoutePolicyPolicyTerm extends \Google\Collection
{
  protected $collection_key = 'actions';
  protected $actionsType = Expr::class;
  protected $actionsDataType = 'array';
  protected $matchType = Expr::class;
  protected $matchDataType = '';
  
  public $priority;

  
  public function setActions($actions)
  {
    $this->actions = $actions;
  }
  
  public function getActions()
  {
    return $this->actions;
  }
  
  public function setMatch(Expr $match)
  {
    $this->match = $match;
  }
  
  public function getMatch()
  {
    return $this->match;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
}


class_alias(RoutePolicyPolicyTerm::class, 'Google_Service_Compute_RoutePolicyPolicyTerm');
