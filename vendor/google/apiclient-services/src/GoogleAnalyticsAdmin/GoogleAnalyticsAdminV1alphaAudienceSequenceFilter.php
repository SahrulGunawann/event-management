<?php


namespace Google\Service\GoogleAnalyticsAdmin;

class GoogleAnalyticsAdminV1alphaAudienceSequenceFilter extends \Google\Collection
{
  protected $collection_key = 'sequenceSteps';
  
  public $scope;
  
  public $sequenceMaximumDuration;
  protected $sequenceStepsType = GoogleAnalyticsAdminV1alphaAudienceSequenceFilterAudienceSequenceStep::class;
  protected $sequenceStepsDataType = 'array';

  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSequenceMaximumDuration($sequenceMaximumDuration)
  {
    $this->sequenceMaximumDuration = $sequenceMaximumDuration;
  }
  
  public function getSequenceMaximumDuration()
  {
    return $this->sequenceMaximumDuration;
  }
  
  public function setSequenceSteps($sequenceSteps)
  {
    $this->sequenceSteps = $sequenceSteps;
  }
  
  public function getSequenceSteps()
  {
    return $this->sequenceSteps;
  }
}


class_alias(GoogleAnalyticsAdminV1alphaAudienceSequenceFilter::class, 'Google_Service_GoogleAnalyticsAdmin_GoogleAnalyticsAdminV1alphaAudienceSequenceFilter');
