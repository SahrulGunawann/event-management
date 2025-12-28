<?php


namespace Google\Service\StreetViewPublish;

class ProcessingFailureDetails extends \Google\Model
{
  protected $gpsDataGapDetailsType = GpsDataGapFailureDetails::class;
  protected $gpsDataGapDetailsDataType = '';
  protected $imuDataGapDetailsType = ImuDataGapFailureDetails::class;
  protected $imuDataGapDetailsDataType = '';
  protected $insufficientGpsDetailsType = InsufficientGpsFailureDetails::class;
  protected $insufficientGpsDetailsDataType = '';
  protected $noOverlapGpsDetailsType = NoOverlapGpsFailureDetails::class;
  protected $noOverlapGpsDetailsDataType = '';
  protected $notOutdoorsDetailsType = NotOutdoorsFailureDetails::class;
  protected $notOutdoorsDetailsDataType = '';

  
  public function setGpsDataGapDetails(GpsDataGapFailureDetails $gpsDataGapDetails)
  {
    $this->gpsDataGapDetails = $gpsDataGapDetails;
  }
  
  public function getGpsDataGapDetails()
  {
    return $this->gpsDataGapDetails;
  }
  
  public function setImuDataGapDetails(ImuDataGapFailureDetails $imuDataGapDetails)
  {
    $this->imuDataGapDetails = $imuDataGapDetails;
  }
  
  public function getImuDataGapDetails()
  {
    return $this->imuDataGapDetails;
  }
  
  public function setInsufficientGpsDetails(InsufficientGpsFailureDetails $insufficientGpsDetails)
  {
    $this->insufficientGpsDetails = $insufficientGpsDetails;
  }
  
  public function getInsufficientGpsDetails()
  {
    return $this->insufficientGpsDetails;
  }
  
  public function setNoOverlapGpsDetails(NoOverlapGpsFailureDetails $noOverlapGpsDetails)
  {
    $this->noOverlapGpsDetails = $noOverlapGpsDetails;
  }
  
  public function getNoOverlapGpsDetails()
  {
    return $this->noOverlapGpsDetails;
  }
  
  public function setNotOutdoorsDetails(NotOutdoorsFailureDetails $notOutdoorsDetails)
  {
    $this->notOutdoorsDetails = $notOutdoorsDetails;
  }
  
  public function getNotOutdoorsDetails()
  {
    return $this->notOutdoorsDetails;
  }
}


class_alias(ProcessingFailureDetails::class, 'Google_Service_StreetViewPublish_ProcessingFailureDetails');
