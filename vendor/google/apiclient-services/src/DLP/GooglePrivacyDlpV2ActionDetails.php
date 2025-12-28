<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2ActionDetails extends \Google\Model
{
  protected $deidentifyDetailsType = GooglePrivacyDlpV2DeidentifyDataSourceDetails::class;
  protected $deidentifyDetailsDataType = '';

  
  public function setDeidentifyDetails(GooglePrivacyDlpV2DeidentifyDataSourceDetails $deidentifyDetails)
  {
    $this->deidentifyDetails = $deidentifyDetails;
  }
  
  public function getDeidentifyDetails()
  {
    return $this->deidentifyDetails;
  }
}


class_alias(GooglePrivacyDlpV2ActionDetails::class, 'Google_Service_DLP_GooglePrivacyDlpV2ActionDetails');
