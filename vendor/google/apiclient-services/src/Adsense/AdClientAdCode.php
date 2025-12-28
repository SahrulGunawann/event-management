<?php


namespace Google\Service\Adsense;

class AdClientAdCode extends \Google\Model
{
  
  public $adCode;
  
  public $ampBody;
  
  public $ampHead;

  
  public function setAdCode($adCode)
  {
    $this->adCode = $adCode;
  }
  
  public function getAdCode()
  {
    return $this->adCode;
  }
  
  public function setAmpBody($ampBody)
  {
    $this->ampBody = $ampBody;
  }
  
  public function getAmpBody()
  {
    return $this->ampBody;
  }
  
  public function setAmpHead($ampHead)
  {
    $this->ampHead = $ampHead;
  }
  
  public function getAmpHead()
  {
    return $this->ampHead;
  }
}


class_alias(AdClientAdCode::class, 'Google_Service_Adsense_AdClientAdCode');
