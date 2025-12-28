<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExamplesRestrictionsNamespace extends \Google\Collection
{
  protected $collection_key = 'deny';
  
  public $allow;
  
  public $deny;
  
  public $namespaceName;

  
  public function setAllow($allow)
  {
    $this->allow = $allow;
  }
  
  public function getAllow()
  {
    return $this->allow;
  }
  
  public function setDeny($deny)
  {
    $this->deny = $deny;
  }
  
  public function getDeny()
  {
    return $this->deny;
  }
  
  public function setNamespaceName($namespaceName)
  {
    $this->namespaceName = $namespaceName;
  }
  
  public function getNamespaceName()
  {
    return $this->namespaceName;
  }
}


class_alias(GoogleCloudAiplatformV1ExamplesRestrictionsNamespace::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExamplesRestrictionsNamespace');
