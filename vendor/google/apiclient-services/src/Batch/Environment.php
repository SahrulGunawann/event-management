<?php


namespace Google\Service\Batch;

class Environment extends \Google\Model
{
  protected $encryptedVariablesType = KMSEnvMap::class;
  protected $encryptedVariablesDataType = '';
  
  public $secretVariables;
  
  public $variables;

  
  public function setEncryptedVariables(KMSEnvMap $encryptedVariables)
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


class_alias(Environment::class, 'Google_Service_Batch_Environment');
