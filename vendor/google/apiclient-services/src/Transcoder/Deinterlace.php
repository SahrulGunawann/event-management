<?php


namespace Google\Service\Transcoder;

class Deinterlace extends \Google\Model
{
  protected $bwdifType = BwdifConfig::class;
  protected $bwdifDataType = '';
  protected $yadifType = YadifConfig::class;
  protected $yadifDataType = '';

  
  public function setBwdif(BwdifConfig $bwdif)
  {
    $this->bwdif = $bwdif;
  }
  
  public function getBwdif()
  {
    return $this->bwdif;
  }
  
  public function setYadif(YadifConfig $yadif)
  {
    $this->yadif = $yadif;
  }
  
  public function getYadif()
  {
    return $this->yadif;
  }
}


class_alias(Deinterlace::class, 'Google_Service_Transcoder_Deinterlace');
