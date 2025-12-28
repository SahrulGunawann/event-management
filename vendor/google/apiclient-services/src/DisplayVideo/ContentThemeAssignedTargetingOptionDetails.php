<?php


namespace Google\Service\DisplayVideo;

class ContentThemeAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const CONTENT_THEME_CONTENT_THEME_UNSPECIFIED = 'CONTENT_THEME_UNSPECIFIED';
  
  public const CONTENT_THEME_CONTENT_THEME_FIGHTING_VIDEO_GAMES = 'CONTENT_THEME_FIGHTING_VIDEO_GAMES';
  
  public const CONTENT_THEME_CONTENT_THEME_MATURE_GAMES = 'CONTENT_THEME_MATURE_GAMES';
  
  public const CONTENT_THEME_CONTENT_THEME_NOT_YET_DETERMINED_HEALTH_SOURCES = 'CONTENT_THEME_NOT_YET_DETERMINED_HEALTH_SOURCES';
  
  public const CONTENT_THEME_CONTENT_THEME_NOT_YET_DETERMINED_NEWS_SOURCES = 'CONTENT_THEME_NOT_YET_DETERMINED_NEWS_SOURCES';
  
  public const CONTENT_THEME_CONTENT_THEME_POLITICS = 'CONTENT_THEME_POLITICS';
  
  public const CONTENT_THEME_CONTENT_THEME_RECENT_NEWS = 'CONTENT_THEME_RECENT_NEWS';
  
  public const CONTENT_THEME_CONTENT_THEME_RELIGION = 'CONTENT_THEME_RELIGION';
  
  public const CONTENT_THEME_CONTENT_THEME_UNPLEASANT_HEALTH_CONTENT = 'CONTENT_THEME_UNPLEASANT_HEALTH_CONTENT';
  
  public const CONTENT_THEME_CONTENT_THEME_UNPLEASANT_NEWS = 'CONTENT_THEME_UNPLEASANT_NEWS';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_UNSPECIFIED = 'CONTENT_THEME_UNSPECIFIED';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_FIGHTING_VIDEO_GAMES = 'CONTENT_THEME_FIGHTING_VIDEO_GAMES';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_MATURE_GAMES = 'CONTENT_THEME_MATURE_GAMES';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_NOT_YET_DETERMINED_HEALTH_SOURCES = 'CONTENT_THEME_NOT_YET_DETERMINED_HEALTH_SOURCES';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_NOT_YET_DETERMINED_NEWS_SOURCES = 'CONTENT_THEME_NOT_YET_DETERMINED_NEWS_SOURCES';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_POLITICS = 'CONTENT_THEME_POLITICS';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_RECENT_NEWS = 'CONTENT_THEME_RECENT_NEWS';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_RELIGION = 'CONTENT_THEME_RELIGION';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_UNPLEASANT_HEALTH_CONTENT = 'CONTENT_THEME_UNPLEASANT_HEALTH_CONTENT';
  
  public const EXCLUDED_CONTENT_THEME_CONTENT_THEME_UNPLEASANT_NEWS = 'CONTENT_THEME_UNPLEASANT_NEWS';
  
  public $contentTheme;
  
  public $excludedContentTheme;
  
  public $excludedTargetingOptionId;

  
  public function setContentTheme($contentTheme)
  {
    $this->contentTheme = $contentTheme;
  }
  
  public function getContentTheme()
  {
    return $this->contentTheme;
  }
  
  public function setExcludedContentTheme($excludedContentTheme)
  {
    $this->excludedContentTheme = $excludedContentTheme;
  }
  
  public function getExcludedContentTheme()
  {
    return $this->excludedContentTheme;
  }
  
  public function setExcludedTargetingOptionId($excludedTargetingOptionId)
  {
    $this->excludedTargetingOptionId = $excludedTargetingOptionId;
  }
  
  public function getExcludedTargetingOptionId()
  {
    return $this->excludedTargetingOptionId;
  }
}


class_alias(ContentThemeAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_ContentThemeAssignedTargetingOptionDetails');
