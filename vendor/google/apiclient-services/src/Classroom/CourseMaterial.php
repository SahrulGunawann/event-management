<?php


namespace Google\Service\Classroom;

class CourseMaterial extends \Google\Model
{
  protected $driveFileType = DriveFile::class;
  protected $driveFileDataType = '';
  protected $formType = Form::class;
  protected $formDataType = '';
  protected $linkType = Link::class;
  protected $linkDataType = '';
  protected $youTubeVideoType = YouTubeVideo::class;
  protected $youTubeVideoDataType = '';

  
  public function setDriveFile(DriveFile $driveFile)
  {
    $this->driveFile = $driveFile;
  }
  
  public function getDriveFile()
  {
    return $this->driveFile;
  }
  
  public function setForm(Form $form)
  {
    $this->form = $form;
  }
  
  public function getForm()
  {
    return $this->form;
  }
  
  public function setLink(Link $link)
  {
    $this->link = $link;
  }
  
  public function getLink()
  {
    return $this->link;
  }
  
  public function setYouTubeVideo(YouTubeVideo $youTubeVideo)
  {
    $this->youTubeVideo = $youTubeVideo;
  }
  
  public function getYouTubeVideo()
  {
    return $this->youTubeVideo;
  }
}


class_alias(CourseMaterial::class, 'Google_Service_Classroom_CourseMaterial');
