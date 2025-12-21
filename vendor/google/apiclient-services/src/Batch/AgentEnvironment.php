<?php


namespace Google\Service\Batch;

class AgentEnvironment extends \Google\Model
{
  protected $encryptedVariablesType = AgentKMSEnvMap::class;
  protected $encryptedVariablesDataType = '';
  
  public $secretVariables;
  
  public $variables;

  
  public function setEncryptedVariables(AgentKMSEnvMap $encryptedVariables)
  {
    $this->encryptedVariables = $encryptedVariables;
  }
  
  public function getEncryptedVariables()
  {
    return $this->encryptedVariables;
  }
  
  public function setSecretVariables($secretVariables)
  {
    $this->secretVariables = $secretVariables;
  }
  
  public function getSecretVariables()
  {
    return $this->secretVariables;
  }
  
  public function setVariables($variables)
  {
    $this->variables = $variables;
  }
  
  public function getVariables()
  {
    return $this->variables;
  }
}


class_alias(AgentEnvironment::class, 'Google_Service_Batch_AgentEnvironment');
