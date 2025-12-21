<?php


namespace Google\Service\ContainerAnalysis;

class FileOccurrence extends \Google\Collection
{
  protected $collection_key = 'filesLicenseInfo';
  public $attributions;
  public $comment;
  public $contributors;
  public $copyright;
  public $filesLicenseInfo;
  public $id;
  public $licenseComments;
  public $licenseConcluded;
  public $notice;

  public function setAttributions($attributions)
  {
    $this->attributions = $attributions;
  }
  public function getAttributions()
  {
    return $this->attributions;
  }
  public function setComment($comment)
  {
    $this->comment = $comment;
  }
  public function getComment()
  {
    return $this->comment;
  }
  public function setContributors($contributors)
  {
    $this->contributors = $contributors;
  }
  public function getContributors()
  {
    return $this->contributors;
  }
  public function setCopyright($copyright)
  {
    $this->copyright = $copyright;
  }
  public function getCopyright()
  {
    return $this->copyright;
  }
  public function setFilesLicenseInfo($filesLicenseInfo)
  {
    $this->filesLicenseInfo = $filesLicenseInfo;
  }
  public function getFilesLicenseInfo()
  {
    return $this->filesLicenseInfo;
  }
  public function setId($id)
  {
    $this->id = $id;
  }
  public function getId()
  {
    return $this->id;
  }
  public function setLicenseComments($licenseComments)
  {
    $this->licenseComments = $licenseComments;
  }
  public function getLicenseComments()
  {
    return $this->licenseComments;
  }
  public function setLicenseConcluded($licenseConcluded)
  {
    $this->licenseConcluded = $licenseConcluded;
  }
  public function getLicenseConcluded()
  {
    return $this->licenseConcluded;
  }
  public function setNotice($notice)
  {
    $this->notice = $notice;
  }
  public function getNotice()
  {
    return $this->notice;
  }
}


class_alias(FileOccurrence::class, 'Google_Service_ContainerAnalysis_FileOccurrence');
