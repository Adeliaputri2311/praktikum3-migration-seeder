<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:test-models')]
#[Description('Command description')]
class TestModels extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== TESTING MODEL RELATIONSHIPS ===');
        $this->newLine();

        // Test User model
        $this->info('1. USER MODEL:');
        $user = \App\Models\User::find(123456);
        if ($user) {
            $this->line('   ✓ User found: ' . $user->username);
            $this->line('   ✓ Email: ' . $user->email);
            $this->line('   ✓ Loans relationship: ' . (method_exists($user, 'loans') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->error('   ✗ User not found');
        }
        $this->newLine();

        // Test Category model
        $this->info('2. CATEGORY MODEL:');
        $category = \App\Models\Category::first();
        if ($category) {
            $this->line('   ✓ Category found: ' . $category->category);
            $this->line('   ✓ Books relationship: ' . (method_exists($category, 'books') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No categories in database');
        }
        $this->newLine();

        // Test Bookshelf model
        $this->info('3. BOOKSHELF MODEL:');
        $bookshelf = \App\Models\Bookshelf::first();
        if ($bookshelf) {
            $this->line('   ✓ Bookshelf found: ' . $bookshelf->name);
            $this->line('   ✓ Books relationship: ' . (method_exists($bookshelf, 'books') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No bookshelves in database');
        }
        $this->newLine();

        // Test Book model
        $this->info('4. BOOK MODEL:');
        $book = \App\Models\Book::first();
        if ($book) {
            $this->line('   ✓ Book found: ' . $book->title);
            $this->line('   ✓ Bookshelf relationship: ' . (method_exists($book, 'bookshelf') ? 'EXISTS' : 'MISSING'));
            $this->line('   ✓ Category relationship: ' . (method_exists($book, 'category') ? 'EXISTS' : 'MISSING'));
            $this->line('   ✓ LoanDetails relationship: ' . (method_exists($book, 'loanDetails') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No books in database');
        }
        $this->newLine();

        // Test Loan model
        $this->info('5. LOAN MODEL:');
        $loan = \App\Models\Loan::first();
        if ($loan) {
            $this->line('   ✓ Loan found: ID ' . $loan->id);
            $this->line('   ✓ User relationship: ' . (method_exists($loan, 'user') ? 'EXISTS' : 'MISSING'));
            $this->line('   ✓ LoanDetails relationship: ' . (method_exists($loan, 'loanDetails') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No loans in database');
        }
        $this->newLine();

        // Test LoanDetail model
        $this->info('6. LOANDETAIL MODEL:');
        $loanDetail = \App\Models\LoanDetail::first();
        if ($loanDetail) {
            $this->line('   ✓ LoanDetail found: ID ' . $loanDetail->id);
            $this->line('   ✓ Loan relationship: ' . (method_exists($loanDetail, 'loan') ? 'EXISTS' : 'MISSING'));
            $this->line('   ✓ Book relationship: ' . (method_exists($loanDetail, 'book') ? 'EXISTS' : 'MISSING'));
            $this->line('   ✓ ReturnRecord relationship: ' . (method_exists($loanDetail, 'returnRecord') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No loan details in database');
        }
        $this->newLine();

        // Test ReturnRecord model
        $this->info('7. RETURNRECORD MODEL:');
        $returnRecord = \App\Models\ReturnRecord::first();
        if ($returnRecord) {
            $this->line('   ✓ ReturnRecord found: ID ' . $returnRecord->id);
            $this->line('   ✓ LoanDetail relationship: ' . (method_exists($returnRecord, 'loanDetail') ? 'EXISTS' : 'MISSING'));
        } else {
            $this->warn('   ! No return records in database');
        }
        $this->newLine();

        $this->info('=== ALL MODELS AND RELATIONSHIPS TESTED ===');
    }
}
