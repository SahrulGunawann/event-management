<?php


namespace Google\Service\Transcoder;

class H264CodecSettings extends \Google\Model
{
  
  public const FRAME_RATE_CONVERSION_STRATEGY_FRAME_RATE_CONVERSION_STRATEGY_UNSPECIFIED = 'FRAME_RATE_CONVERSION_STRATEGY_UNSPECIFIED';
  
  public const FRAME_RATE_CONVERSION_STRATEGY_DOWNSAMPLE = 'DOWNSAMPLE';
  
  public const FRAME_RATE_CONVERSION_STRATEGY_DROP_DUPLICATE = 'DROP_DUPLICATE';
  
  public $allowOpenGop;
  
  public $aqStrength;
  
  public $bFrameCount;
  
  public $bPyramid;
  
  public $bitrateBps;
  
  public $crfLevel;
  
  public $enableTwoPass;
  
  public $entropyCoder;
  
  public $frameRate;
  
  public $frameRateConversionStrategy;
  
  public $gopDuration;
  
  public $gopFrameCount;
  
  public $heightPixels;
  protected $hlgType = H264ColorFormatHLG::class;
  protected $hlgDataType = '';
  
  public $pixelFormat;
  
  public $preset;
  
  public $profile;
  
  public $rateControlMode;
  protected $sdrType = H264ColorFormatSDR::class;
  protected $sdrDataType = '';
  
  public $tune;
  
  public $vbvFullnessBits;
  
  public $vbvSizeBits;
  
  public $widthPixels;

  
  public function setAllowOpenGop($allowOpenGop)
  {
    $this->allowOpenGop = $allowOpenGop;
  }
  
  public function getAllowOpenGop()
  {
    return $this->allowOpenGop;
  }
  public function setAqStrength($aqStrength)
  {
    $this->aqStrength = $aqStrength;
  }
  public function getAqStrength()
  {
    return $this->aqStrength;
  }
  
  public function setBFrameCount($bFrameCount)
  {
    $this->bFrameCount = $bFrameCount;
  }
  
  public function getBFrameCount()
  {
    return $this->bFrameCount;
  }
  
  public function setBPyramid($bPyramid)
  {
    $this->bPyramid = $bPyramid;
  }
  
  public function getBPyramid()
  {
    return $this->bPyramid;
  }
  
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
  
  public function setEnableTwoPass($enableTwoPass)
  {
    $this->enableTwoPass = $enableTwoPass;
  }
  
  public function getEnableTwoPass()
  {
    return $this->enableTwoPass;
  }
  
  public function setEntropyCoder($entropyCoder)
  {
    $this->entropyCoder = $entropyCoder;
  }
  
  public function getEntropyCoder()
  {
    return $this->entropyCoder;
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
  
  public function setHlg(H264ColorFormatHLG $hlg)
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
  
  public function setPreset($preset)
  {
    $this->preset = $preset;
  }
  
  public function getPreset()
  {
    return $this->preset;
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
  
  public function setSdr(H264ColorFormatSDR $sdr)
  {
    $this->sdr = $sdr;
  }
  
  public function getSdr()
  {
    return $this->sdr;
  }
  
  public function setTune($tune)
  {
    $this->tune = $tune;
  }
  
  public function getTune()
  {
    return $this->tune;
  }
  
  public function setVbvFullnessBits($vbvFullnessBits)
  {
    $this->vbvFullnessBits = $vbvFullnessBits;
  }
  
  public function getVbvFullnessBits()
  {
    return $this->vbvFullnessBits;
  }
  
  public function setVbvSizeBits($vbvSizeBits)
  {
    $this->vbvSizeBits = $vbvSizeBits;
  }
  
  public function getVbvSizeBits()
  {
    return $this->vbvSizeBits;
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


class_alias(H264CodecSettings::class, 'Google_Service_Transcoder_H264CodecSettings');
