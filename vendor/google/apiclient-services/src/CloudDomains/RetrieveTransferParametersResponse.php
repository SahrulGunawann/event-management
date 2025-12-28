<?php


namespace Google\Service\CloudDomains;

class RetrieveTransferParametersResponse extends \Google\Model
{
  protected $transferParametersType = TransferParameters::class;
  protected $transferParametersDataType = '';

  
  public function setTransferParameters(TransferParameters $transferParameters)
  {
    $this->transferParameters = $transferParameters;
  }
  
  public function getTransferParameters()
  {
    return $this->transferParameters;
  }
}


class_alias(RetrieveTransferParametersResponse::class, 'Google_Service_CloudDomains_RetrieveTransferParametersResponse');
