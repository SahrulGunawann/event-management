<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ToolTLSConfig extends \Google\Collection
{
  protected $collection_key = 'caCerts';
  protected $caCertsType = GoogleCloudDialogflowCxV3ToolTLSConfigCACert::class;
  protected $caCertsDataType = 'array';

  
  public function setCaCerts($caCerts)
  {
    $this->caCerts = $caCerts;
  }
  
  public function getCaCerts()
  {
    return $this->caCerts;
  }
}


class_alias(GoogleCloudDialogflowCxV3ToolTLSConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ToolTLSConfig');
