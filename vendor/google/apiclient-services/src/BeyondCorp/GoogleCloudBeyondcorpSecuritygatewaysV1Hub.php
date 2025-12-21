<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1Hub extends \Google\Model
{
  protected $internetGatewayType = GoogleCloudBeyondcorpSecuritygatewaysV1InternetGateway::class;
  protected $internetGatewayDataType = '';

  
  public function setInternetGateway(GoogleCloudBeyondcorpSecuritygatewaysV1InternetGateway $internetGateway)
  {
    $this->internetGateway = $internetGateway;
  }
  
  public function getInternetGateway()
  {
    return $this->internetGateway;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1Hub::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1Hub');
