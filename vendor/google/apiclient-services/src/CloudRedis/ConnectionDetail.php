<?php


namespace Google\Service\CloudRedis;

class ConnectionDetail extends \Google\Model
{
  protected $pscAutoConnectionType = PscAutoConnection::class;
  protected $pscAutoConnectionDataType = '';
  protected $pscConnectionType = PscConnection::class;
  protected $pscConnectionDataType = '';

  
  public function setPscAutoConnection(PscAutoConnection $pscAutoConnection)
  {
    $this->pscAutoConnection = $pscAutoConnection;
  }
  
  public function getPscAutoConnection()
  {
    return $this->pscAutoConnection;
  }
  
  public function setPscConnection(PscConnection $pscConnection)
  {
    $this->pscConnection = $pscConnection;
  }
  
  public function getPscConnection()
  {
    return $this->pscConnection;
  }
}


class_alias(ConnectionDetail::class, 'Google_Service_CloudRedis_ConnectionDetail');
