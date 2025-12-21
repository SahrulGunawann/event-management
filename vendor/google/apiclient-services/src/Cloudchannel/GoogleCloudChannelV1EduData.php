<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1EduData extends \Google\Model
{
  
  public const INSTITUTE_SIZE_INSTITUTE_SIZE_UNSPECIFIED = 'INSTITUTE_SIZE_UNSPECIFIED';
  
  public const INSTITUTE_SIZE_SIZE_1_100 = 'SIZE_1_100';
  
  public const INSTITUTE_SIZE_SIZE_101_500 = 'SIZE_101_500';
  
  public const INSTITUTE_SIZE_SIZE_501_1000 = 'SIZE_501_1000';
  
  public const INSTITUTE_SIZE_SIZE_1001_2000 = 'SIZE_1001_2000';
  
  public const INSTITUTE_SIZE_SIZE_2001_5000 = 'SIZE_2001_5000';
  
  public const INSTITUTE_SIZE_SIZE_5001_10000 = 'SIZE_5001_10000';
  
  public const INSTITUTE_SIZE_SIZE_10001_OR_MORE = 'SIZE_10001_OR_MORE';
  
  public const INSTITUTE_TYPE_INSTITUTE_TYPE_UNSPECIFIED = 'INSTITUTE_TYPE_UNSPECIFIED';
  
  public const INSTITUTE_TYPE_K12 = 'K12';
  
  public const INSTITUTE_TYPE_UNIVERSITY = 'UNIVERSITY';
  
  public $instituteSize;
  
  public $instituteType;
  
  public $website;

  
  public function setInstituteSize($instituteSize)
  {
    $this->instituteSize = $instituteSize;
  }
  
  public function getInstituteSize()
  {
    return $this->instituteSize;
  }
  
  public function setInstituteType($instituteType)
  {
    $this->instituteType = $instituteType;
  }
  
  public function getInstituteType()
  {
    return $this->instituteType;
  }
  
  public function setWebsite($website)
  {
    $this->website = $website;
  }
  
  public function getWebsite()
  {
    return $this->website;
  }
}


class_alias(GoogleCloudChannelV1EduData::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1EduData');
