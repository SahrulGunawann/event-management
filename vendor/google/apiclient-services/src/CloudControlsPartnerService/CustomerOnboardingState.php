<?php


namespace Google\Service\CloudControlsPartnerService;

class CustomerOnboardingState extends \Google\Collection
{
  protected $collection_key = 'onboardingSteps';
  protected $onboardingStepsType = CustomerOnboardingStep::class;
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


class_alias(CustomerOnboardingState::class, 'Google_Service_CloudControlsPartnerService_CustomerOnboardingState');
