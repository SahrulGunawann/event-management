<?php


namespace Google\Service\CloudHealthcare;

class DeidentifyConfig extends \Google\Model
{
  protected $dicomType = DicomConfig::class;
  protected $dicomDataType = '';
  protected $fhirType = FhirConfig::class;
  protected $fhirDataType = '';
  protected $imageType = ImageConfig::class;
  protected $imageDataType = '';
  protected $textType = TextConfig::class;
  protected $textDataType = '';
  
  public $useRegionalDataProcessing;

  
  public function setDicom(DicomConfig $dicom)
  {
    $this->dicom = $dicom;
  }
  
  public function getDicom()
  {
    return $this->dicom;
  }
  
  public function setFhir(FhirConfig $fhir)
  {
    $this->fhir = $fhir;
  }
  
  public function getFhir()
  {
    return $this->fhir;
  }
  
  public function setImage(ImageConfig $image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setText(TextConfig $text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setUseRegionalDataProcessing($useRegionalDataProcessing)
  {
    $this->useRegionalDataProcessing = $useRegionalDataProcessing;
  }
  
  public function getUseRegionalDataProcessing()
  {
    return $this->useRegionalDataProcessing;
  }
}


class_alias(DeidentifyConfig::class, 'Google_Service_CloudHealthcare_DeidentifyConfig');
