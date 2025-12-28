<?php


namespace Google\Service\SQLAdmin;

class SslCertsInsertResponse extends \Google\Model
{
  protected $clientCertType = SslCertDetail::class;
  protected $clientCertDataType = '';
  
  public $kind;
  protected $operationType = Operation::class;
  protected $operationDataType = '';
  protected $serverCaCertType = SslCert::class;
  protected $serverCaCertDataType = '';

  
  public function setClientCert(SslCertDetail $clientCert)
  {
    $this->clientCert = $clientCert;
  }
  
  public function getClientCert()
  {
    return $this->clientCert;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setOperation(Operation $operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setServerCaCert(SslCert $serverCaCert)
  {
    $this->serverCaCert = $serverCaCert;
  }
  
  public function getServerCaCert()
  {
    return $this->serverCaCert;
  }
}


class_alias(SslCertsInsertResponse::class, 'Google_Service_SQLAdmin_SslCertsInsertResponse');
