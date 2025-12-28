<?php


namespace Google\Service\Classroom;

class Feed extends \Google\Model
{
  
  public const FEED_TYPE_FEED_TYPE_UNSPECIFIED = 'FEED_TYPE_UNSPECIFIED';
  
  public const FEED_TYPE_DOMAIN_ROSTER_CHANGES = 'DOMAIN_ROSTER_CHANGES';
  
  public const FEED_TYPE_COURSE_ROSTER_CHANGES = 'COURSE_ROSTER_CHANGES';
  
  public const FEED_TYPE_COURSE_WORK_CHANGES = 'COURSE_WORK_CHANGES';
  protected $courseRosterChangesInfoType = CourseRosterChangesInfo::class;
  protected $courseRosterChangesInfoDataType = '';
  protected $courseWorkChangesInfoType = CourseWorkChangesInfo::class;
  protected $courseWorkChangesInfoDataType = '';
  
  public $feedType;

  
  public function setCourseRosterChangesInfo(CourseRosterChangesInfo $courseRosterChangesInfo)
  {
    $this->courseRosterChangesInfo = $courseRosterChangesInfo;
  }
  
  public function getCourseRosterChangesInfo()
  {
    return $this->courseRosterChangesInfo;
  }
  
  public function setCourseWorkChangesInfo(CourseWorkChangesInfo $courseWorkChangesInfo)
  {
    $this->courseWorkChangesInfo = $courseWorkChangesInfo;
  }
  
  public function getCourseWorkChangesInfo()
  {
    return $this->courseWorkChangesInfo;
  }
  
  public function setFeedType($feedType)
  {
    $this->feedType = $feedType;
  }
  
  public function getFeedType()
  {
    return $this->feedType;
  }
}


class_alias(Feed::class, 'Google_Service_Classroom_Feed');
