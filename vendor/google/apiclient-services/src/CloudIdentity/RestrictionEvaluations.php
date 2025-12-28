<?php


namespace Google\Service\CloudIdentity;

class RestrictionEvaluations extends \Google\Model
{
  protected $memberRestrictionEvaluationType = MembershipRoleRestrictionEvaluation::class;
  protected $memberRestrictionEvaluationDataType = '';

  
  public function setMemberRestrictionEvaluation(MembershipRoleRestrictionEvaluation $memberRestrictionEvaluation)
  {
    $this->memberRestrictionEvaluation = $memberRestrictionEvaluation;
  }
  
  public function getMemberRestrictionEvaluation()
  {
    return $this->memberRestrictionEvaluation;
  }
}


class_alias(RestrictionEvaluations::class, 'Google_Service_CloudIdentity_RestrictionEvaluations');
