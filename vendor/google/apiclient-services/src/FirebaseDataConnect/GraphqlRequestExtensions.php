<?php


namespace Google\Service\FirebaseDataConnect;

class GraphqlRequestExtensions extends \Google\Model
{
  protected $impersonateType = Impersonation::class;
  protected $impersonateDataType = '';

  
  public function setImpersonate(Impersonation $impersonate)
  {
    $this->impersonate = $impersonate;
  }
  
  public function getImpersonate()
  {
    return $this->impersonate;
  }
}


class_alias(GraphqlRequestExtensions::class, 'Google_Service_FirebaseDataConnect_GraphqlRequestExtensions');
