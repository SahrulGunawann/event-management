<?php


namespace Google\Service\AndroidPublisher;

class CanceledStateContext extends \Google\Model
{
  protected $developerInitiatedCancellationType = DeveloperInitiatedCancellation::class;
  protected $developerInitiatedCancellationDataType = '';
  protected $replacementCancellationType = ReplacementCancellation::class;
  protected $replacementCancellationDataType = '';
  protected $systemInitiatedCancellationType = SystemInitiatedCancellation::class;
  protected $systemInitiatedCancellationDataType = '';
  protected $userInitiatedCancellationType = UserInitiatedCancellation::class;
  protected $userInitiatedCancellationDataType = '';

  
  public function setDeveloperInitiatedCancellation(DeveloperInitiatedCancellation $developerInitiatedCancellation)
  {
    $this->developerInitiatedCancellation = $developerInitiatedCancellation;
  }
  
  public function getDeveloperInitiatedCancellation()
  {
    return $this->developerInitiatedCancellation;
  }
  
  public function setReplacementCancellation(ReplacementCancellation $replacementCancellation)
  {
    $this->replacementCancellation = $replacementCancellation;
  }
  
  public function getReplacementCancellation()
  {
    return $this->replacementCancellation;
  }
  
  public function setSystemInitiatedCancellation(SystemInitiatedCancellation $systemInitiatedCancellation)
  {
    $this->systemInitiatedCancellation = $systemInitiatedCancellation;
  }
  
  public function getSystemInitiatedCancellation()
  {
    return $this->systemInitiatedCancellation;
  }
  
  public function setUserInitiatedCancellation(UserInitiatedCancellation $userInitiatedCancellation)
  {
    $this->userInitiatedCancellation = $userInitiatedCancellation;
  }
  
  public function getUserInitiatedCancellation()
  {
    return $this->userInitiatedCancellation;
  }
}


class_alias(CanceledStateContext::class, 'Google_Service_AndroidPublisher_CanceledStateContext');
