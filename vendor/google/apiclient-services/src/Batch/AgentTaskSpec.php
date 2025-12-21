<?php


namespace Google\Service\Batch;

class AgentTaskSpec extends \Google\Collection
{
  protected $collection_key = 'runnables';
  protected $environmentType = AgentEnvironment::class;
  protected $environmentDataType = '';
  protected $loggingOptionType = AgentTaskLoggingOption::class;
  protected $loggingOptionDataType = '';
  
  public $maxRunDuration;
  protected $runnablesType = AgentTaskRunnable::class;
  protected $runnablesDataType = 'array';
  protected $userAccountType = AgentTaskUserAccount::class;
  protected $userAccountDataType = '';

  
  public function setEnvironment(AgentEnvironment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setLoggingOption(AgentTaskLoggingOption $loggingOption)
  {
    $this->loggingOption = $loggingOption;
  }
  
  public function getLoggingOption()
  {
    return $this->loggingOption;
  }
  
  public function setMaxRunDuration($maxRunDuration)
  {
    $this->maxRunDuration = $maxRunDuration;
  }
  
  public function getMaxRunDuration()
  {
    return $this->maxRunDuration;
  }
  
  public function setRunnables($runnables)
  {
    $this->runnables = $runnables;
  }
  
  public function getRunnables()
  {
    return $this->runnables;
  }
  
  public function setUserAccount(AgentTaskUserAccount $userAccount)
  {
    $this->userAccount = $userAccount;
  }
  
  public function getUserAccount()
  {
    return $this->userAccount;
  }
}


class_alias(AgentTaskSpec::class, 'Google_Service_Batch_AgentTaskSpec');
