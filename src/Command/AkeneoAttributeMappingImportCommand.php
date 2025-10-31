<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use App\Services\SpreadSheetReader;
use App\Repository\AttributeMappingsRepository as AttributeMappingsRepository;

#[AsCommand(
    name: 'akeneo:attribute-mapping:import',
    description: 'Import attribute mapping data from Excel file',
)]
class AkeneoAttributeMappingImportCommand extends Command
{
    const attributeMappingFile = "./public/data/attribute-mappings.xlsx";

    public function __construct(
        private SpreadSheetReader $spreadSheetReader,
        private AttributeMappingsRepository $attributeMappingsRepository    
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument('arg1', InputArgument::OPTIONAL, 'Argument description')
            ->addOption('option1', null, InputOption::VALUE_NONE, 'Option description')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $arg1 = $input->getArgument('arg1');
        $rawData = $this->spreadSheetReader->loadNormalData(self::attributeMappingFile);

        foreach($rawData as $attributeMapping)
        {
            $this->attributeMappingsRepository->saveAttributeMappingData($attributeMapping);
        }


        $io->success('Attribute mapping imported success.');

        return Command::SUCCESS;
    }
}
