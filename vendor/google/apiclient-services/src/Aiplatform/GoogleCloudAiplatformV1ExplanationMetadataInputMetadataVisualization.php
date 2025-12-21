<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplanationMetadataInputMetadataVisualization extends \Google\Model
{
  
  public const COLOR_MAP_COLOR_MAP_UNSPECIFIED = 'COLOR_MAP_UNSPECIFIED';
  
  public const COLOR_MAP_PINK_GREEN = 'PINK_GREEN';
  
  public const COLOR_MAP_VIRIDIS = 'VIRIDIS';
  
  public const COLOR_MAP_RED = 'RED';
  
  public const COLOR_MAP_GREEN = 'GREEN';
  
  public const COLOR_MAP_RED_GREEN = 'RED_GREEN';
  
  public const COLOR_MAP_PINK_WHITE_GREEN = 'PINK_WHITE_GREEN';
  
  public const OVERLAY_TYPE_OVERLAY_TYPE_UNSPECIFIED = 'OVERLAY_TYPE_UNSPECIFIED';
  
  public const OVERLAY_TYPE_NONE = 'NONE';
  
  public const OVERLAY_TYPE_ORIGINAL = 'ORIGINAL';
  
  public const OVERLAY_TYPE_GRAYSCALE = 'GRAYSCALE';
  
  public const OVERLAY_TYPE_MASK_BLACK = 'MASK_BLACK';
  
  public const POLARITY_POLARITY_UNSPECIFIED = 'POLARITY_UNSPECIFIED';
  
  public const POLARITY_POSITIVE = 'POSITIVE';
  
  public const POLARITY_NEGATIVE = 'NEGATIVE';
  
  public const POLARITY_BOTH = 'BOTH';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_PIXELS = 'PIXELS';
  
  public const TYPE_OUTLINES = 'OUTLINES';
  
  public $clipPercentLowerbound;
  
  public $clipPercentUpperbound;
  
  public $colorMap;
  
  public $overlayType;
  
  public $polarity;
  
  public $type;

  
  public function setClipPercentLowerbound($clipPercentLowerbound)
  {
    $this->clipPercentLowerbound = $clipPercentLowerbound;
  }
  
  public function getClipPercentLowerbound()
  {
    return $this->clipPercentLowerbound;
  }
  
  public function setClipPercentUpperbound($clipPercentUpperbound)
  {
    $this->clipPercentUpperbound = $clipPercentUpperbound;
  }
  
  public function getClipPercentUpperbound()
  {
    return $this->clipPercentUpperbound;
  }
  
  public function setColorMap($colorMap)
  {
    $this->colorMap = $colorMap;
  }
  
  public function getColorMap()
  {
    return $this->colorMap;
  }
  
  public function setOverlayType($overlayType)
  {
    $this->overlayType = $overlayType;
  }
  
  public function getOverlayType()
  {
    return $this->overlayType;
  }
  
  public function setPolarity($polarity)
  {
    $this->polarity = $polarity;
  }
  
  public function getPolarity()
  {
    return $this->polarity;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudAiplatformV1ExplanationMetadataInputMetadataVisualization::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplanationMetadataInputMetadataVisualization');
