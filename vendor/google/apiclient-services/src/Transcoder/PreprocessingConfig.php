<?php


namespace Google\Service\Transcoder;

class PreprocessingConfig extends \Google\Model
{
  protected $audioType = Audio::class;
  protected $audioDataType = '';
  protected $colorType = Color::class;
  protected $colorDataType = '';
  protected $cropType = Crop::class;
  protected $cropDataType = '';
  protected $deblockType = Deblock::class;
  protected $deblockDataType = '';
  protected $deinterlaceType = Deinterlace::class;
  protected $deinterlaceDataType = '';
  protected $denoiseType = Denoise::class;
  protected $denoiseDataType = '';
  protected $padType = Pad::class;
  protected $padDataType = '';

  
  public function setAudio(Audio $audio)
  {
    $this->audio = $audio;
  }
  
  public function getAudio()
  {
    return $this->audio;
  }
  
  public function setColor(Color $color)
  {
    $this->color = $color;
  }
  
  public function getColor()
  {
    return $this->color;
  }
  
  public function setCrop(Crop $crop)
  {
    $this->crop = $crop;
  }
  
  public function getCrop()
  {
    return $this->crop;
  }
  
  public function setDeblock(Deblock $deblock)
  {
    $this->deblock = $deblock;
  }
  
  public function getDeblock()
  {
    return $this->deblock;
  }
  
  public function setDeinterlace(Deinterlace $deinterlace)
  {
    $this->deinterlace = $deinterlace;
  }
  
  public function getDeinterlace()
  {
    return $this->deinterlace;
  }
  
  public function setDenoise(Denoise $denoise)
  {
    $this->denoise = $denoise;
  }
  
  public function getDenoise()
  {
    return $this->denoise;
  }
  
  public function setPad(Pad $pad)
  {
    $this->pad = $pad;
  }
  
  public function getPad()
  {
    return $this->pad;
  }
}


class_alias(PreprocessingConfig::class, 'Google_Service_Transcoder_PreprocessingConfig');
