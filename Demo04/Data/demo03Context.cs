using Demo04.Models;
using Microsoft.EntityFrameworkCore;
using System;
using System.Collections.Generic;
using System.Linq;
using System.Threading.Tasks;

namespace Demo04.Data
{
    public class demo03Context:DbContext
    {
        public demo03Context(DbContextOptions<demo03Context>options):base(options)
        {

        }
        public DbSet<producto> producto { get; set; }
        public DbSet<categoria> categoria { get; set; }

    }
}
