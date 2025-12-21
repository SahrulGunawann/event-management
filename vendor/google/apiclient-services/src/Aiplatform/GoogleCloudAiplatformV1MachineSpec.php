<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MachineSpec extends \Google\Model
{
  
  public const ACCELERATOR_TYPE_ACCELERATOR_TYPE_UNSPECIFIED = 'ACCELERATOR_TYPE_UNSPECIFIED';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_K80 = 'NVIDIA_TESLA_K80';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_P100 = 'NVIDIA_TESLA_P100';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_V100 = 'NVIDIA_TESLA_V100';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_P4 = 'NVIDIA_TESLA_P4';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_T4 = 'NVIDIA_TESLA_T4';
  
  public const ACCELERATOR_TYPE_NVIDIA_TESLA_A100 = 'NVIDIA_TESLA_A100';
  
  public const ACCELERATOR_TYPE_NVIDIA_A100_80GB = 'NVIDIA_A100_80GB';
  
  public const ACCELERATOR_TYPE_NVIDIA_L4 = 'NVIDIA_L4';
  
  public const ACCELERATOR_TYPE_NVIDIA_H100_80GB = 'NVIDIA_H100_80GB';
  
  public const ACCELERATOR_TYPE_NVIDIA_H100_MEGA_80GB = 'NVIDIA_H100_MEGA_80GB';
  
  public const ACCELERATOR_TYPE_NVIDIA_H200_141GB = 'NVIDIA_H200_141GB';
  
  public const ACCELERATOR_TYPE_NVIDIA_B200 = 'NVIDIA_B200';
  
  public const ACCELERATOR_TYPE_NVIDIA_GB200 = 'NVIDIA_GB200';
  
  public const ACCELERATOR_TYPE_NVIDIA_RTX_PRO_6000 = 'NVIDIA_RTX_PRO_6000';
  
  public const ACCELERATOR_TYPE_TPU_V2 = 'TPU_V2';
  
  public const ACCELERATOR_TYPE_TPU_V3 = 'TPU_V3';
  
  public const ACCELERATOR_TYPE_TPU_V4_POD = 'TPU_V4_POD';
  
  public const ACCELERATOR_TYPE_TPU_V5_LITEPOD = 'TPU_V5_LITEPOD';
  
  public $acceleratorCount;
  
  public $acceleratorType;
  
  public $gpuPartitionSize;
  
  public $machineType;
  protected $reservationAffinityType = GoogleCloudAiplatformV1ReservationAffinity::class;
  protected $reservationAffinityDataType = '';
  
  public $tpuTopology;

  
  public function setAcceleratorCount($acceleratorCount)
  {
    $this->acceleratorCount = $acceleratorCount;
  }
  
  public function getAcceleratorCount()
  {
    return $this->acceleratorCount;
  }
  
  public function setAcceleratorType($acceleratorType)
  {
    $this->acceleratorType = $acceleratorType;
  }
  
  public function getAcceleratorType()
  {
    return $this->acceleratorType;
  }
  
  public function setGpuPartitionSize($gpuPartitionSize)
  {
    $this->gpuPartitionSize = $gpuPartitionSize;
  }
  
  public function getGpuPartitionSize()
  {
    return $this->gpuPartitionSize;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setReservationAffinity(GoogleCloudAiplatformV1ReservationAffinity $reservationAffinity)
  {
    $this->reservationAffinity = $reservationAffinity;
  }
  
  public function getReservationAffinity()
  {
    return $this->reservationAffinity;
  }
  
  public function setTpuTopology($tpuTopology)
  {
    $this->tpuTopology = $tpuTopology;
  }
  
  public function getTpuTopology()
  {
    return $this->tpuTopology;
  }
}


class_alias(GoogleCloudAiplatformV1MachineSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MachineSpec');
