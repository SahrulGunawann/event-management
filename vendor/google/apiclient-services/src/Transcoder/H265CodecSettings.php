<?php


namespace Google\Service\Transcoder;

class H265CodecSettings extends \Google\Model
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
  
  public $frameRate;
  
  public $frameRateConversionStrategy;
  
  public $gopDuration;
  
  public $gopFrameCount;
  protected $hdr10Type = H265ColorFormatHDR10::class;
  protected $hdr10DataType = '';
  
  public $heightPixels;
  protected $hlgType = H265ColorFormatHLG::class;
  protected $hlgDataType = '';
  
  public $pixelFormat;
  
  public $preset;
  
  public $profile;
  
  public $rateControlMode;
  protected $sdrType = H265ColorFormatSDR::class;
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
  
  public function setHdr10(H265ColorFormatHDR10 $hdr10)
  {
    $this->hdr10 = $hdr10;
  }
  
  public function getHdr10()
  {
    return $this->hdr10;
  }
  
  public function setHeightPixels($heightPixels)
  {
    $this->heightPixels = $heightPixels;
  }
  
  public function getHeightPixels()
  {
    return $this->heightPixels;
  }
  
  public function setHlg(H265ColorFormatHLG $hlg)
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
  
  public function setSdr(H265ColorFormatSDR $sdr)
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


class_alias(H265CodecSettings::class, 'Google_Service_Transcoder_H265CodecSettings');
