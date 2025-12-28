<?php


namespace Google\Service\CloudIdentity;

class MemberRestriction extends \Google\Model
{
  protected $evaluationType = RestrictionEvaluation::class;
  protected $evaluationDataType = '';
  
  public $query;

  
  public function setEvaluation(RestrictionEvaluation $evaluation)
  {
    $this->evaluation = $evaluation;
  }
  
  public function getEvaluation()
  {
    return $this->evaluation;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
}


class_alias(MemberRestriction::class, 'Google_Service_CloudIdentity_MemberRestriction');
