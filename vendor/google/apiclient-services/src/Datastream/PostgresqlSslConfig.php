<?php


namespace Google\Service\Datastream;

class PostgresqlSslConfig extends \Google\Model
{
  protected $serverAndClientVerificationType = ServerAndClientVerification::class;
  protected $serverAndClientVerificationDataType = '';
  protected $serverVerificationType = ServerVerification::class;
  protected $serverVerificationDataType = '';

  
  public function setServerAndClientVerification(ServerAndClientVerification $serverAndClientVerification)
  {
    $this->serverAndClientVerification = $serverAndClientVerification;
  }
  
  public function getServerAndClientVerification()
  {
    return $this->serverAndClientVerification;
  }
  
  public function setServerVerification(ServerVerification $serverVerification)
  {
    $this->serverVerification = $serverVerification;
  }
  
  public function getServerVerification()
  {
    return $this->serverVerification;
  }
}


class_alias(PostgresqlSslConfig::class, 'Google_Service_Datastream_PostgresqlSslConfig');
