<?php


namespace Google\Service\CloudControlsPartnerService;

class WorkloadOnboardingState extends \Google\Collection
{
  protected $collection_key = 'onboardingSteps';
  protected $onboardingStepsType = WorkloadOnboardingStep::class;
  protected $onboardingStepsDataType = 'array';

  
  public function setOnboardingSteps($onboardingSteps)
  {
    $this->onboardingSteps = $onboardingSteps;
  }
  
  public function getOnboardingSteps()
  {
    return $this->onboardingSteps;
  }
}


class_alias(WorkloadOnboardingState::class, 'Google_Service_CloudControlsPartnerService_WorkloadOnboardingState');
