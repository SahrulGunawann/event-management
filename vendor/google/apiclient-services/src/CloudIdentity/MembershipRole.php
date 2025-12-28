<?php


namespace Google\Service\CloudIdentity;

class MembershipRole extends \Google\Model
{
  protected $expiryDetailType = ExpiryDetail::class;
  protected $expiryDetailDataType = '';
  
  public $name;
  protected $restrictionEvaluationsType = RestrictionEvaluations::class;
  protected $restrictionEvaluationsDataType = '';

  
  public function setExpiryDetail(ExpiryDetail $expiryDetail)
  {
    $this->expiryDetail = $expiryDetail;
  }
  
  public function getExpiryDetail()
  {
    return $this->expiryDetail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestrictionEvaluations(RestrictionEvaluations $restrictionEvaluations)
  {
    $this->restrictionEvaluations = $restrictionEvaluations;
  }
  
  public function getRestrictionEvaluations()
  {
    return $this->restrictionEvaluations;
  }
}


class_alias(MembershipRole::class, 'Google_Service_CloudIdentity_MembershipRole');
