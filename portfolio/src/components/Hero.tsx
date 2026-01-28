import Image from "next/image";
import Link from "next/link";

export default function Hero() {
  return (
    <section className="w-full max-w-5xl mx-auto py-24 px-6 sm:py-28">
      <div className="grid gap-10 sm:grid-cols-[1.2fr_.8fr] items-center">
        <div className="space-y-6">
          <h1 className="text-4xl sm:text-5xl font-bold tracking-tight">
            Software Developer Portfolio
          </h1>
          <p className="text-lg text-zinc-600 dark:text-zinc-400">
            Building robust web applications with modern technologies. Focused on performance, accessibility, and clean architecture.
          </p>
          <div className="flex flex-wrap gap-3">
            <Link
              href="#projects"
              className="inline-flex items-center rounded-full bg-foreground text-background px-5 h-11 font-medium transition-colors hover:bg-[#383838] dark:hover:bg-[#ccc]"
            >
              View Projects
            </Link>
            <a
              href="mailto:developer@example.com"
              className="inline-flex items-center rounded-full border border-black/[.08] dark:border-white/[.145] px-5 h-11 font-medium transition-colors hover:border-transparent hover:bg-black/[.04] dark:hover:bg-[#1a1a1a]"
            >
              Contact
            </a>
          </div>
        </div>
        <div className="flex justify-center sm:justify-end">
          <div className="relative w-40 h-40 sm:w-52 sm:h-52 rounded-full overflow-hidden ring-1 ring-black/[.08] dark:ring-white/[.145]">
            <Image src="/vercel.svg" alt="Avatar" fill className="p-8 dark:invert" />
          </div>
        </div>
      </div>
    </section>
  );
}
