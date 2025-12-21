<?php


namespace Google\Service\BinaryAuthorization;

class Scope extends \Google\Model
{
  
  public $kubernetesNamespace;
  
  public $kubernetesServiceAccount;

  
  public function setKubernetesNamespace($kubernetesNamespace)
  {
    $this->kubernetesNamespace = $kubernetesNamespace;
  }
  
  public function getKubernetesNamespace()
  {
    return $this->kubernetesNamespace;
  }
  
  public function setKubernetesServiceAccount($kubernetesServiceAccount)
  {
    $this->kubernetesServiceAccount = $kubernetesServiceAccount;
  }
  
  public function getKubernetesServiceAccount()
  {
    return $this->kubernetesServiceAccount;
  }
}


class_alias(Scope::class, 'Google_Service_BinaryAuthorization_Scope');
