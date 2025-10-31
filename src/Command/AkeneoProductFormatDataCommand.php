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
use App\Services\ProductFormatter;
use Symfony\Component\Console\Question\Question;

#[AsCommand(
    name: 'akeneo:product-format:data',
    description: 'Add a short description for your command',
)]
class AkeneoProductFormatDataCommand extends Command
{
    CONST PRODUCTFILE = './public/product/books.xlsx';
    CONST CATEGORY = 'Books';

    public function __construct(
        private SpreadSheetReader $spreadSheetReader,
        private ProductFormatter $productFormatter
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
        $helper = $this->getHelper('question');
        $localeQuestion = new Question('Please enter the name of the locale (default: en_US) : ', 'en_US');
        $channelQuestion = new Question('Please enter the name of the channel (default: allegro) : ', 'allegro');
        $localeCode = $helper->ask($input, $output, $localeQuestion) ?? 'en_US';
        $channelCode = $helper->ask($input, $output, $channelQuestion) ?? 'allegro';

        $productData = $this->spreadSheetReader->loadProductData(self::PRODUCTFILE);
        $products = [];
        $iterations = 0;

        foreach($productData as $product) {
            $formattedArray = $this->productFormatter->formatProductData($product, $localeCode, $channelCode, self::CATEGORY);
            if (0 == $iterations) {
                $products[] = array_keys($formattedArray);
                $products[] = array_values($formattedArray);
            } else {
                $products[] = array_values($formattedArray);
            }
            $iterations = $iterations + 1;
        }

        $this->spreadSheetReader->saveData($products, self::CATEGORY);
        $io->success('You have a new command! Now make it your own! Pass --help to see your options.allegro');

        return Command::SUCCESS;
    }
    
}
