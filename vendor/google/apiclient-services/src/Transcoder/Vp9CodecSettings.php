<?php


namespace Google\Service\Transcoder;

class Vp9CodecSettings extends \Google\Model
{
  
  public const FRAME_RATE_CONVERSION_STRATEGY_FRAME_RATE_CONVERSION_STRATEGY_UNSPECIFIED = 'FRAME_RATE_CONVERSION_STRATEGY_UNSPECIFIED';
  
  public const FRAME_RATE_CONVERSION_STRATEGY_DOWNSAMPLE = 'DOWNSAMPLE';
  
  public const FRAME_RATE_CONVERSION_STRATEGY_DROP_DUPLICATE = 'DROP_DUPLICATE';
  
  public $bitrateBps;
  
  public $crfLevel;
  
  public $frameRate;
  
  public $frameRateConversionStrategy;
  
  public $gopDuration;
  
  public $gopFrameCount;
  
  public $heightPixels;
  protected $hlgType = Vp9ColorFormatHLG::class;
  protected $hlgDataType = '';
  
  public $pixelFormat;
  
  public $profile;
  
  public $rateControlMode;
  protected $sdrType = Vp9ColorFormatSDR::class;
  protected $sdrDataType = '';
  
  public $widthPixels;

  
  public function setBitrateBps($bitrateBps)
  {
    $this->bitrateBps = $bitrateBps;
  }
  
  public function getBitrateBps()
  {
    return $this->bitrateBps;
  }
  
  public function setCrfLevel($crfLevel)
  {
    $this->crfLevel = $crfLevel;
  }
  
  public function getCrfLevel()
  {
    return $this->crfLevel;
  }
  public function setFrameRate($frameRate)
  {
    $this->frameRate = $frameRate;
  }
  public function getFrameRate()
  {
    return $this->frameRate;
  }
  
  public function setFrameRateConversionStrategy($frameRateConversionStrategy)
  {
    $this->frameRateConversionStrategy = $frameRateConversionStrategy;
  }
  
  public function getFrameRateConversionStrategy()
  {
    return $this->frameRateConversionStrategy;
  }
  
  public function setGopDuration($gopDuration)
  {
    $this->gopDuration = $gopDuration;
  }
  
  public function getGopDuration()
  {
    return $this->gopDuration;
  }
  
  public function setGopFrameCount($gopFrameCount)
  {
    $this->gopFrameCount = $gopFrameCount;
  }
  
  public function getGopFrameCount()
  {
    return $this->gopFrameCount;
  }
  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
  }
  
  public function setHlg(Vp9ColorFormatHLG $hlg)
  {
    $this->hlg = $hlg;
  }
  
  public function getHlg()
  {
    return $this->hlg;
  }
  
  public function setPixelFormat($pixelFormat)
  {
    $this->pixelFormat = $pixelFormat;
  }
  
  public function getPixelFormat()
  {
    return $this->pixelFormat;
  }
  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setRateControlMode($rateControlMode)
  {
    $this->rateControlMode = $rateControlMode;
  }
  
  public function getRateControlMode()
  {
    return $this->rateControlMode;
  }
  
  public function setSdr(Vp9ColorFormatSDR $sdr)
  {
    $this->sdr = $sdr;
  }
  
  public function getSdr()
  {
    return $this->sdr;
  }
  
  public function setWidthPixels($widthPixels)
  {
    $this->widthPixels = $widthPixels;
  }
  
  public function getWidthPixels()
  {
    return $this->widthPixels;
  }
}


class_alias(Vp9CodecSettings::class, 'Google_Service_Transcoder_Vp9CodecSettings');
