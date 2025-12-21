<?php


namespace Google\Service\DisplayVideo;

class PrismaCpeCode extends \Google\Model
{
  
  public $prismaClientCode;
  
  public $prismaEstimateCode;
  
  public $prismaProductCode;

  
  public function setPrismaClientCode($prismaClientCode)
  {
    $this->prismaClientCode = $prismaClientCode;
  }
  
  public function getPrismaClientCode()
  {
    return $this->prismaClientCode;
  }
  
  public function setPrismaEstimateCode($prismaEstimateCode)
  {
    $this->prismaEstimateCode = $prismaEstimateCode;
  }
  
  public function getPrismaEstimateCode()
  {
    return $this->prismaEstimateCode;
  }
  
  public function setPrismaProductCode($prismaProductCode)
  {
    $this->prismaProductCode = $prismaProductCode;
  }
  
  public function getPrismaProductCode()
  {
    return $this->prismaProductCode;
  }
}


class_alias(PrismaCpeCode::class, 'Google_Service_DisplayVideo_PrismaCpeCode');
