<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2Rule extends \Google\Model
{
  protected $boostActionType = GoogleCloudRetailV2RuleBoostAction::class;
  protected $boostActionDataType = '';
  protected $conditionType = GoogleCloudRetailV2Condition::class;
  protected $conditionDataType = '';
  protected $doNotAssociateActionType = GoogleCloudRetailV2RuleDoNotAssociateAction::class;
  protected $doNotAssociateActionDataType = '';
  protected $filterActionType = GoogleCloudRetailV2RuleFilterAction::class;
  protected $filterActionDataType = '';
  protected $forceReturnFacetActionType = GoogleCloudRetailV2RuleForceReturnFacetAction::class;
  protected $forceReturnFacetActionDataType = '';
  protected $ignoreActionType = GoogleCloudRetailV2RuleIgnoreAction::class;
  protected $ignoreActionDataType = '';
  protected $onewaySynonymsActionType = GoogleCloudRetailV2RuleOnewaySynonymsAction::class;
  protected $onewaySynonymsActionDataType = '';
  protected $pinActionType = GoogleCloudRetailV2RulePinAction::class;
  protected $pinActionDataType = '';
  protected $redirectActionType = GoogleCloudRetailV2RuleRedirectAction::class;
  protected $redirectActionDataType = '';
  protected $removeFacetActionType = GoogleCloudRetailV2RuleRemoveFacetAction::class;
  protected $removeFacetActionDataType = '';
  protected $replacementActionType = GoogleCloudRetailV2RuleReplacementAction::class;
  protected $replacementActionDataType = '';
  protected $twowaySynonymsActionType = GoogleCloudRetailV2RuleTwowaySynonymsAction::class;
  protected $twowaySynonymsActionDataType = '';

  
  public function setBoostAction(GoogleCloudRetailV2RuleBoostAction $boostAction)
  {
    $this->boostAction = $boostAction;
  }
  
  public function getBoostAction()
  {
    return $this->boostAction;
  }
  
  public function setCondition(GoogleCloudRetailV2Condition $condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDoNotAssociateAction(GoogleCloudRetailV2RuleDoNotAssociateAction $doNotAssociateAction)
  {
    $this->doNotAssociateAction = $doNotAssociateAction;
  }
  
  public function getDoNotAssociateAction()
  {
    return $this->doNotAssociateAction;
  }
  
  public function setFilterAction(GoogleCloudRetailV2RuleFilterAction $filterAction)
  {
    $this->filterAction = $filterAction;
  }
  
  public function getFilterAction()
  {
    return $this->filterAction;
  }
  
  public function setForceReturnFacetAction(GoogleCloudRetailV2RuleForceReturnFacetAction $forceReturnFacetAction)
  {
    $this->forceReturnFacetAction = $forceReturnFacetAction;
  }
  
  public function getForceReturnFacetAction()
  {
    return $this->forceReturnFacetAction;
  }
  
  public function setIgnoreAction(GoogleCloudRetailV2RuleIgnoreAction $ignoreAction)
  {
    $this->ignoreAction = $ignoreAction;
  }
  
  public function getIgnoreAction()
  {
    return $this->ignoreAction;
  }
  
  public function setOnewaySynonymsAction(GoogleCloudRetailV2RuleOnewaySynonymsAction $onewaySynonymsAction)
  {
    $this->onewaySynonymsAction = $onewaySynonymsAction;
  }
  
  public function getOnewaySynonymsAction()
  {
    return $this->onewaySynonymsAction;
  }
  
  public function setPinAction(GoogleCloudRetailV2RulePinAction $pinAction)
  {
    $this->pinAction = $pinAction;
  }
  
  public function getPinAction()
  {
    return $this->pinAction;
  }
  
  public function setRedirectAction(GoogleCloudRetailV2RuleRedirectAction $redirectAction)
  {
    $this->redirectAction = $redirectAction;
  }
  
  public function getRedirectAction()
  {
    return $this->redirectAction;
  }
  
  public function setRemoveFacetAction(GoogleCloudRetailV2RuleRemoveFacetAction $removeFacetAction)
  {
    $this->removeFacetAction = $removeFacetAction;
  }
  
  public function getRemoveFacetAction()
  {
    return $this->removeFacetAction;
  }
  
  public function setReplacementAction(GoogleCloudRetailV2RuleReplacementAction $replacementAction)
  {
    $this->replacementAction = $replacementAction;
  }
  
  public function getReplacementAction()
  {
    return $this->replacementAction;
  }
  
  public function setTwowaySynonymsAction(GoogleCloudRetailV2RuleTwowaySynonymsAction $twowaySynonymsAction)
  {
    $this->twowaySynonymsAction = $twowaySynonymsAction;
  }
  
  public function getTwowaySynonymsAction()
  {
    return $this->twowaySynonymsAction;
  }
}


class_alias(GoogleCloudRetailV2Rule::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2Rule');
