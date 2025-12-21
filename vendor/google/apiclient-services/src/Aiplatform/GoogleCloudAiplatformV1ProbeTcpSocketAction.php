<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ProbeTcpSocketAction extends \Google\Model
{
  
  public $host;
  
  public $port;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(GoogleCloudAiplatformV1ProbeTcpSocketAction::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ProbeTcpSocketAction');
